# TEST_SCENARIOS.md — Business Logic Validation

> Konkrétne scenáre s očakávanými výsledkami. Každý scenár musí byť pokrytý feature testom (Pest 3) v `tests/Feature/`. Tieto scenáre sú zlatý štandard validácie biznisovej logiky — ak prejdú zelenou, produkt funguje správne aj keď unit testy chytili všetko ostatné.

---

## SCENÁR 1 — FIFO základný flow

**Setup:**
- Zákazník `cust-001`, žiadne body na začiatku
- Import 1. január 2026: pripíše `+1000 b`, expires_at = 1. január 2027
- Import 1. február 2026: pripíše `+500 b`, expires_at = 1. február 2027

**Akcia:** 1. marec 2026 zákazník objedná bonus za `700 b`

**Očakávaný stav po objednávke:**

| points_credits row | original | consumed | remaining | expires_at |
|---|---|---|---|---|
| Jan import | 1000 | 700 | 300 | 1. jan 2027 |
| Feb import | 500 | 0 | 500 | 1. feb 2027 |

- `points_consumption` má 1 záznam: `spend_id = X, credit_id = Jan_import, amount = 700`
- Vypočítaný balance: `300 + 500 = 800 b`
- Žiadny `users.points_balance` stĺpec sa neaktualizuje (neexistuje)

**Pasť:** Ak balance po spende vyjde `1000 + 500 - 700 = 800` ale ostane sediet na pôvodných credits riadkoch bez consumption mapping — FIFO je rozbité a expirácia bude rátať zle.

---

## SCENÁR 2 — Refund vytvára fresh credit

**Setup:**
- Zákazník `cust-001` má z scenár 1 zostatok `800 b`, z toho `300 b` z Jan cohortu (expires 1. jan 2027) a `500 b` z Feb cohortu (expires 1. feb 2027)
- 5. marec 2026 objedná fyzický bonus za `1500 b` — checkout odčíta z balance

**Po checkoute:**

| credit | consumed | remaining |
|---|---|---|
| Jan import | 1000 (300 nové z Mar 5) | 0 |
| Feb import | 500 | 0 |
| ❗ Treba ďalších 700 b — KDE SA VEZME? |

**Pasť 1:** Zákazník nemá dostatok bodov! Checkout musí toto zachytiť **pred** vytvorením objednávky (validation), nie pri commit-e.

**Upravený setup:** Zákazník má pred objednávkou `2000 b` (vrátane staršieho cohortu). Spotrebovaných 1500 spôsobí konzumáciu od najstaršieho.

**Akcia:** 1. apríl 2026 admin objednávku zamietne (napr. veľkosť nedostupná).

**Očakávaný stav po refund-e:**

- Pôvodné `points_consumption` záznamy zostávajú netknuté (audit trail)
- Vznikne **NOVÝ** `points_credits` riadok:
  - `amount = 1500`
  - `created_at = 1. apr 2026`
  - `expires_at = 1. apríl 2027` ← **fresh 12 mesiacov, NIE zostatok pôvodnej expirácie**
  - `source = 'refund'`, `source_ref = order.id`
- V audit logu: `OrderDeclined { order_id: X, refund_credit_id: Y, reason: '...' }`

**Pasť:** Niektoré loyalty systémy „oživia" pôvodne spotrebované body — to znamená, že ak zákazník čakal mesiac na schválenie a dostane refund, jeho refundované body majú expiry už za 11 mesiacov. To je customer-hostile. Preto **refund = nový credit s fresh 12M**.

---

## SCENÁR 3 — Storno (záporný riadok v importe)

**Setup:**
- Zákazník `cust-001` má z predošlých importov `2000 b` celkom (cohorty: Jan 1000, Feb 500, Mar 500)

**Akcia:** Apríl import obsahuje pre `cust-001` storno: `-9120 CZK` (čo je `-362 b` pri marec ECB kurze).

**Očakávaný stav po importe:**

Je to **otvorená otázka pre Adama** ([blocking] v PLAN.md). Možné prístupy:

**A) Storno ako negatívny credit row:**
- Vznikne `points_credits` riadok s `amount = -362`
- Balance = `2000 - 362 = 1638`
- Storno credit má `expires_at = NULL` (nikdy neexpiruje, lebo to nie je „benefit")

**B) Storno ako spend (konzumuje od najstaršieho):**
- Vznikne `points_spends` riadok s `amount = 362, type = 'storno'`
- Konzumuje 362 b z Jan cohortu (najstarší)
- Balance: `638 + 500 + 500 = 1638`

**C) Storno ako reverse (vyhľadá pôvodný import a ten sa pokusí stornovať konkrétny credit):**
- Komplikované, nie odporúčané pre MVP

**Odporúčanie v PLAN.md:** Začať s prístupom B (storno = spend type='storno'). Konzumuje od najstaršieho, ako bežný spend. Audit log obsahuje referenciu na SAP import, ktorý storno priniesol.

**Edge case:** Zákazník má len `200 b`, storno je `-362 b`. Možnosti:
- Negatívny balance (jednoduchšie, ale customer pošepol „mám -162 b?")
- Limit na 0 + warning v audit logu (pragmatickejšie)
- Manuálny zásah admina (otravné)

**Default odporúčanie:** Limit na 0, log warning. Doménovo to znamená že zákazník v ten mesiac vrátil viac, než zarobil — Sto účtovná evidencia to vyrieši inak.

---

## SCENÁR 4 — CZK → EUR konverzia, floor na konci

**Setup:**
- Zákazník `cust-002` (CZ org, sales org `Sto CZ`)
- Import za marec 2026
- ECB kurz 1. mar 2026: `25,182 CZK/EUR` (uložené v `fx_rates` tabuľke)

**SAP riadky pre tohto zákazníka:**

| riadok | hrubý obrat CZK |
|---|---|
| 1 | 12 480,00 |
| 2 | 8 920,40 |
| 3 | 9 839,60 |
| **Spolu** | **31 240,00 CZK** |

**Výpočet bodov (správny postup):**
1. Agreguj všetky riadky zákazníka: `31 240,00 CZK`
2. Konvertuj na EUR: `31 240,00 / 25,182 = 1 240,5210...`
3. Floor: `1240` bodov
4. Vytvor JEDEN `points_credits` row pre zákazníka s `amount = 1240`

**Pasť (zlý postup):**
1. Per-row konverzia: `12480/25.182 = 495.59`, `8920.40/25.182 = 354.31`, `9839.60/25.182 = 390.74`
2. Per-row floor: `495 + 354 + 390 = 1239`
3. **❌ Vznikol rozdiel `-1 b`** kvôli zaokruhľovaniu na úrovni riadkov

Pre 700 zákazníkov a 12 mesiacov to je `8400 strait​ených bodov ročne` — zákazníci si všimnú a sťažujú sa. **Floor sa robí RAZ, na konci, na agregovanom EUR čísle.**

**Pasť 2:** Decimal precision. Použiť `BigDecimal` (cez `brick/math`) alebo `Money` cez `moneyphp/money` — NIKDY čistý PHP `float`.

**Test prípady:**
- Mena `EUR` (Sto SK): žiadna konverzia, len agregát + floor
- Mena `CZK` (Sto CZ): konverzia + floor
- Mena `CZK` ale chýba kurz v `fx_rates` pre daný mesiac → import fails s jasným error message: „ECB kurz pre 1. mar 2026 nie je k dispozícii. Stiahni najprv (Nastavenia → Kurzy mien → Aktualizovať)."

---

## SCENÁR 5 — Spend cez viac cohortov (FIFO konzumácia)

**Setup:**
- Zákazník `cust-001`:
  - Jan 1, 2026: `+1000 b` (cohort A)
  - Feb 1, 2026: `+500 b` (cohort B)
  - Mar 1, 2026: `+200 b` (cohort C)

**Akcia:** 15. mar 2026 spend `1300 b`

**Očakávaná konzumácia (FIFO — najstarší prvý):**

| consumption row | spend_id | credit_id | amount |
|---|---|---|---|
| 1 | spend_X | A (Jan) | 1000 |
| 2 | spend_X | B (Feb) | 300 |

**Po spende:**
| credit | remaining |
|---|---|
| A (Jan) | 0 |
| B (Feb) | 200 |
| C (Mar) | 200 |

- Balance: `0 + 200 + 200 = 400 b` ✓
- Vznikli **2 consumption rows** (nie jeden, lebo spend prešiel cez dva cohorty)

**Pasť:** Implementácia, ktorá konzumuje vždy iba z jedného (prvého) cohortu a zlyhá ak nestačí — to nie je FIFO, to je „first-cohort-or-bust".

---

## SCENÁR 6 — Expiry s parciálnou consumption

**Setup:**
- Zákazník `cust-001`, 1. január 2025 dostal `+1000 b`, expires 1. január 2026
- 1. jún 2025 minul `300 b` (z toho cohortu)

**Akcia:** Cron job `php artisan points:expire` beží 1. január 2026 o 02:00

**Očakávaný stav:**

- Cohort A má `remaining = 700` (1000 - 300 spend)
- Cron job vytvorí `points_expiry_log` záznam: `credit_id = A, expired_amount = 700, expired_at = 2026-01-01 02:00:00`
- Vznikne `points_spends` row s `amount = 700, type = 'expiry'` (interný spend)
- Vznikne `points_consumption` row mapping spend → credit A
- Cohort A teraz má `remaining = 0`
- Balance zákazníka klesol o 700

**Pasť 1:** Hard delete `points_credits` ktorých `expires_at < now()`. Týmto sa ROZBIJE audit trail. Kredit zostáva, len je celý skonzumovaný `expiry` spend-om.

**Pasť 2:** Cron job nebeží idempotentne. Ak admin spustí `points:expire --date=2026-01-01` 2x, body expirujú 2x → balance klesne 2x. Job musí kontrolovať či už expiration log existuje pre danú kombináciu credit_id + run_date.

**Test:**
```php
test('expired credits are consumed by expiry spend, not deleted', function () {
    Carbon::setTestNow('2025-01-01');
    $credit = PointsCredit::factory()->create(['amount' => 1000, 'expires_at' => '2026-01-01']);
    $customer->spend(300);

    Carbon::setTestNow('2026-01-01 02:00:00');
    Artisan::call('points:expire');

    expect($credit->fresh()->id)->toBeInt(); // not deleted
    expect($customer->balance())->toBe(0);
    expect(PointsExpiryLog::where('credit_id', $credit->id)->count())->toBe(1);
});
```

---

## SCENÁR 7 — Concurrent spend (locking)

**Setup:**
- Zákazník `cust-001` má `1500 b`
- V dvoch tab-och (alebo zariadeniach) súčasne klikne „Objednať" — bonus A za `1000 b`, bonus B za `1000 b`
- Obidve requesty prídu do servera v rozdiele <100ms

**Očakávané správanie:**

- Práve **JEDNA** objednávka prejde úspešne
- Druhá zlyhá s chybou: „Nemáte dostatok bodov. Aktuálny zostatok: 500 b."
- Zákazník vidí explicitnú správu, nie crash ani 500 error

**Implementácia:**
```php
DB::transaction(function () use ($customer, $bonus) {
    $credits = PointsCredit::where('customer_id', $customer->id)
        ->whereRaw('remaining > 0')
        ->orderBy('created_at')
        ->lockForUpdate()  // ← tu sa to deje
        ->get();

    $balance = $credits->sum('remaining');

    if ($balance < $bonus->cost_points) {
        throw new InsufficientBalanceException();
    }

    // FIFO konzumácia + create order
});
```

**Pasť:** Bez `lockForUpdate()` obidve transakcie čítajú balance `1500`, obidve vyhodnotia že stačí na `1000`, obidve vytvoria order, balance klesne na `-500`.

**Test:** Použiť Pest test s `pcntl_fork` alebo simulovať cez 2 paralelné requesty na endpoint.

---

## SCENÁR 8 — Reimport rovnakého súboru (idempotency)

**Setup:**
- Admin nahral `SK_Sales_2026-03.xlsx` 14. apr 2026 → spracovaný úspešne, 1240805 b pripísaných 726 zákazníkom
- Súbor má SHA-256 hash `a3f8...b27c` uložený v `sales_imports.file_hash`

**Akcia:** Admin nahrá **ten istý súbor** znova (omylom alebo testom)

**Očakávané správanie:**

- Pred parsovaním sa vypočíta hash uploadovaného súboru
- Hash sa hľadá v `sales_imports` tabuľke
- Match nájdený → zobrazí sa **warning screen** (nie hard error):
  > *„Tento súbor (`SK_Sales_2026-03.xlsx`, hash `a3f8...b27c`) bol už úspešne importovaný 14. apr 2026 o 09:42 (admin: adam@sto.sk). Chcete pokračovať aj tak? (Nový import duplikuje pripísané body!)"*
- 2 buttons: „Zrušiť" (default) a „Áno, importovať aj napriek duplikátu"
- Ak admin potvrdí duplikát, import prebehne ako nový import — vzniknú **nové** credits s novými dátumami expirácie. Logger zapíše `DuplicateImportConfirmed { admin_id, original_import_id }` do audit logu.

**Test:**
```php
test('reimport of same file shows warning screen', function () {
    $file = $this->fakeXlsxFile('SK_Sales_2026-03.xlsx');
    $hash = hash_file('sha256', $file->getPathname());
    SalesImport::factory()->create(['file_hash' => $hash, 'period' => '2026-03']);

    $response = $this->actingAs($admin)->post('/admin/imports', ['file' => $file]);

    $response->assertViewIs('admin.imports.duplicate-warning');
    $response->assertSee('už úspešne importovaný');
});
```

---

## SCENÁR 9 — Nový zákazník zo SAP (auto-create)

**Setup:**
- SAP import obsahuje riadok pre SAP ID `71890` — Murárske práce Demo, s.r.o., Trenčín
- V `customers` tabuľke žiadny záznam s týmto SAP ID

**Očakávané správanie:**

- Pri commit-e importu sa vytvorí **nový `customers` riadok**:
  - `sap_id = 71890`
  - `company_name = 'Murárske práce Demo, s.r.o.'`
  - `city = 'Trenčín'`
  - `email = NULL`
  - `status = 'pending_invite'`
  - `user_id = NULL` (no auth user yet)
- `points_credits` riadok sa pripíše tomuto novému `customer_id`
- V admin UI (Zákazníci → Pozvánky) sa zobrazí riadok s tlačidlom „Pozvať" — admin si zoženie email kontakt zákazníka offline a klikne pozvať
- Pri klike na „Pozvať" sa vytvorí `users` riadok s emailom + magic-link token (platnosť 7 dní)
- Email s magic-linkom sa pošle: „Vítame vás vo vernostnom programe Sto Slovensko. Aktivujte si účet a vyzbierajte body za vašu lojálnosť. (link)"
- Po prvom prihlásení cez magic link: `customers.status = 'active'`, `customers.user_id = X`

**Pasť 1:** Body pripísať aj keď nemá email — to je správne. Body čakajú na neho.

**Pasť 2:** Ak v ďalšom importe príde rovnaký SAP ID 71890, NEVYTVÁRAŤ duplikát! Match cez `sap_id`, len pripíš ďalšie body k existujúcemu `customer_id`.

---

## SCENÁR 10 — Order lifecycle states (state machine)

**Stavy objednávky:**

```
created (interný, ihneď prechádza do pending)
  ↓
pending  ←─────────────────┐
  ↓                         │
  ├─→ on_hold (admin)       │
  │     ↓                   │
  │     └────────────────→ ─┘
  │
  ├─→ accepted ──→ delivered (fyzické) | downloaded (digitálne)
  │
  └─→ declined → refunded (auto, vytvorí fresh credit)
```

**Očakávané prechody a side-effecty:**

| Z | Do | Trigger | Side-effect |
|---|---|---|---|
| `created` | `pending` | order::create | Body odpočítané, mail „Objednávka prijatá" zákazníkovi |
| `pending` | `on_hold` | admin tlačidlo „Pozastaviť" + dôvod | Mail zákazníkovi „Objednávka pozastavená — dôvod: X" |
| `pending` | `accepted` | admin „Schváliť" | Mail „Objednávka schválená" + (digitálne: download link, fyzické: prep ship-out) |
| `pending` | `declined` | admin „Zamietnuť" + dôvod | Mail „Zamietnuté — dôvod: X. Body vrátené.", refund credit s fresh 12M |
| `on_hold` | `pending` | admin „Vrátiť do queue" | (žiaden mail) |
| `on_hold` | `accepted` / `declined` | rovnako ako pending | rovnako |
| `accepted` (digital) | `downloaded` | zákazník stiahne | Audit log download |
| `accepted` (physical) | `delivered` | admin označí | Mail „Objednávka doručená" |

**Forbidden prechody:**
- `accepted → declined` — nikdy. Ak admin schválil, hotovo. (Treba reklamáciu mimo systému.)
- `declined → accepted` — nikdy. Treba urobiť novú objednávku.
- `delivered → declined` — obvious.

**Test:** Pre každý forbidden prechod feature test, ktorý overí že odpoveď je 422 alebo similar a stav objednávky sa nezmenil.

---

## Dodatok — ako tieto scenáre používať

1. Pri implementácii každého milestone z PLAN.md — najprv napíš Pest feature test pre relevantné scenáre, **potom** kód.
2. Ak narazíš na edge case ktorý tu nie je popísaný, **pridaj ho sem** ako nový scenár (PR proti tomuto súboru) a v PLAN.md sa naň odkáž.
3. Pri review s Adamom: prejdite spolu scenáre 2 (refund), 3 (storno) a 6 (expiry) — to sú 3 najnebezpečnejšie miesta na tichú chybu.
