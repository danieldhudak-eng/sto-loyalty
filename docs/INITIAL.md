# INITIAL.md — Sto Loyalty Platform

> **Toto je master prompt pre Claude Code. Pri novej session ho prečítaj prvý.**

---

## Kontext

Staviame **B2B vernostnú (loyalty) platformu pre Sto Slovensko, s.r.o.** — internú aplikáciu, do ktorej sa prihlasujú stavební partneri a profesionálni zákazníci, ktorí pravidelne nakupujú Sto produkty cez sales orgs Sto SK a Sto CZ.

Princíp:
- Každý mesiac **administrátor nahraje SAP export** (xlsx) s tržbami za predošlý mesiac.
- Systém prepočíta tržby na body (**1 EUR = 1 bod**, CZK sa konvertuje cez ECB referenčný kurz prvého dňa daného mesiaca, finálny floor).
- Body **expirujú 12 mesiacov od dátumu pripísania** (FIFO model — preto sú jednotlivé prípisy oddelené, NIE jeden zlý balance stĺpec na zákazníka).
- Zákazník v aplikácii **vyberá z katalógu bonusov** (digitálne — kurzy, BIM knižnice, technické príručky; fyzické — pracovné odevy, ochranné prostriedky, náradie, kancelárske darčeky).
- Každá objednávka prechádza **manuálnym schválením administrátorom** (1–3 pracovné dni). Pri zamietnutí sa body vrátia s **fresh 12-mesačnou platnosťou** od dátumu vrátenia.

Cieľová skupina: ~700 aktívnych B2B zákazníkov v SK + CZ. Front-end v slovenčine.

---

## Co máš urobiť (kroky v poradí)

### KROK 1: Načítaj všetky dokumenty

Prečítaj v tomto poradí:

1. **`docs/INITIAL.md`** — tento dokument (kontext, princípy, kroky)
2. **`docs/CLAUDE.md`** — kódové konvencie, stack, anti-patterny, doménové pravidlá
3. **`docs/PLAN.md`** — šablóna plánu (vyplníš ju v KROKU 2)
4. **`docs/SEED_BONUSES.md`** — seed dáta (kategórie, bonusy, demo zákazníci)
5. **`docs/TEST_SCENARIOS.md`** — konkrétne business cases ktorých výsledky musí kód zladiť
6. **`docs/mockups/00-index.html`** + ostatné mockupy — vizuálna referencia (pozri sekciu „Použitie mockupov" nižšie)
7. **`storage/app/sap-imports/SK_Sales_*.xlsx`** — reálny SAP súbor na otestovanie parsera

### KROK 2: Vyplň PLAN.md a STOP

`PLAN.md` je šablóna. Vyplň všetky sekcie podľa toho, čo si zistil z dokumentov a SAP súboru:

- **Pre-flight checklist** — overené veci (design tokens vyextrahované do `resources/css/tokens.css`, brand farba `#FFD700`, font stack)
- **Data model** — finálny zoznam tabuliek a vzťahov (musí obsahovať `points_credits`, `points_spends`, `points_consumption` ako oddelené tabuľky; nie jeden balance stĺpec)
- **Route map** — všetky URL pre `web` (verejné), `/app/*` (zákazník) a `/admin/*` (admin)
- **Background jobs** — denný expiry job (02:00), týždenná ECB FX refresh, denný notification job (09:00)
- **SAP file format** — zdokumentuj quirks z reálneho súboru (skryté sheety typu `_com.sap.ip.bi.xl.hiddensheet`, header rozdelený na 2 riadky, encoding obdobia v hlavičke stĺpca, merged-cell forward-fill pre Sales Org, normalizácia desatinnej čiarky/bodky, záporné storno hodnoty)
- **Implementation milestones** — rozseknuté na zmysluplné fázy (auth & permissions → import flow → catalog & ordering → admin queue → notifications → polish)
- **Otvorené otázky pre Adama** — všetko čo nie je jednoznačne dané v dokumentoch (pozri tip nižšie)

**Po vyplnení PLAN.md PRESTAŇ s prácou.** Nepíš žiaden kód. Povedz Adamovi: *„PLAN.md je vyplnený. Skontroluj prosím otvorené otázky v sekcii X — bez odpovedí na ne nemôžem pokračovať s implementáciou."*

### KROK 3: Iteruj po milestonoch

Až keď Adam schváli PLAN.md a odpovie na otvorené otázky, postupuj milestone po milestone. Po každom milestone:
1. Spusti `sail test`, `sail pint`, `sail artisan migrate:fresh --seed`
2. Manuálne otestuj proti relevantným scenárom z `TEST_SCENARIOS.md`
3. Aktualizuj **Decisions log** v CLAUDE.md ak si urobil non-trivial rozhodnutie
4. Stop a daj vedieť Adamovi že milestone je hotový

---

## Tipy pre vyplnenie PLAN.md

### Otvorené otázky, ktoré sa Adama spýtať

Niektoré veci sú v dokumentoch jednoznačne dané (napr. 1 EUR = 1 bod, FIFO model, 12-mesačná expirácia, fresh expiry pri refunde). Iné NIE SÚ a treba ich vyriešiť pred implementáciou:

1. **Storno bez krytia bodmi.** Čo ak SAP import obsahuje storno -362 b pre zákazníka, ktorý medzitým minul všetky body? Negatívny balance? Limit na 0 a log? Manuálny zásah admina?
2. **FX kurz pre refund.** Pri vrátení bodov za zamietnutú objednávku — sú body vrátené v rovnakom množstve ako pôvodne odpočítané (jednoduché), alebo sa prepočítajú aktuálnym kurzom? (Odporúčanie: rovnaké množstvo, jednoduchšie a férovejšie.)
3. **SLA pre admin schvaľovanie.** V mockupoch je „1–3 pracovné dni". Je to záväzok alebo informačný odhad? Eskalácia po N dňoch?
4. **Email provider.** Postmark, SendGrid, Mailgun, Mailtrap, vlastný SMTP? Ovplyvňuje to konfiguráciu a testy.
5. **Pozvánka pre nového zákazníka (`pending_invite` stav).** Manuálne posielaný admin tlačidlom „Poslať pozvánku" alebo automaticky po vytvorení? Magic link s akou platnosťou?
6. **Audit log retention.** Koľko mesiacov/rokov držať activitylog záznamy? GDPR požiadavky?
7. **Customer self-service.** Môže si zákazník v aplikácii zmeniť svoju doručovaciu adresu? Email? Heslo (nie, lebo magic-link only) — alebo jediný kontakt je cez admina?
8. **SAP file delivery.** Admin nahráva manuálne cez UI (mám to v mockupe 07), alebo aj automaticky cez nejakú shared folder/S3/SFTP integráciu? (Pre MVP odporúčam manuálne.)
9. **Multi-admin.** Bude viac adminov? Alebo len Adam? Audit log loguje aj akcie ostatných adminov.
10. **Stock pre fyzické bonusy.** Mám v JSON `variants` column (`{"M": 18, "L": 22}`). Ako sa stock aktualizuje — manuálne adminom v UI, alebo CSV import? (Odporúčanie: manuálne v UI pre MVP.)

Pridaj ich do PLAN.md sekcie **„Otvorené otázky"** s priorit ​​tagmi `[blocking]` (treba odpoveď pred implementáciou) alebo `[non-blocking]` (default zvolíš ty, Adam môže neskôr meniť).

---

## Použitie mockupov

V `docs/mockups/` je 7 HTML obrazoviek (00-index, 01-catalog, 02-dashboard, 03-bonus-detail, 04-checkout, 05-my-orders, 06-admin-orders, 07-admin-import).

**Mockupy sú design intent, nie code-to-copy.**

- ✅ Použi ich na pochopenie informačnej hierarchie, layout-u, farby a accent decisions
- ✅ Vyextrahuj brand tokens (`--color-brand: #FFD700`, ostatné premenné z `:root`) do **`resources/css/tokens.css`** — to je single source of truth pre Laravel app
- ✅ Pre admin chrome použi tmavý sidebar (čierny `#1A1A1A` s žltými accentmi) — zámerne odlišný register od customer-side white-on-light
- ❌ Nepokúšaj sa pixel-perfect kopírovať SVG ilustrácie produktov — tie sú v mockupoch len placeholder. V produkcii pôjdu reálne fotky cez Spatie medialibrary
- ❌ Inline embedded SVG loga rozseknij — daj `logo-sk.svg` do `public/` a referenčne sa naň odkazuj

**Brand decisions, ktoré sa musia zachovať:**
- Žltá `#FFD700` len na pozadí + tmavý text (kontrast bielej textu na žltej zlyhá)
- Cena ostáva v tmavom inku (`#1A1A1A`) so žltým „highlighter" prúžkom pod číslom
- Stock-low badge ostáva červený (`#DC2626`) — univerzálny alert
- Expiry callouts v peach/burnt-orange tóne (`#FEEDD5` bg + `#9A3412` ink) — odlíšené od brand žltej

---

## Non-negotiables (krížom-cez-srdce pravidlá)

Tieto pravidlá sú **business-critical**. Ich porušenie znamená že produkt nefunguje správne, aj keď unit testy prejdú zelenou.

1. **FIFO model bodov je mandatorný.** Žiadny `users.points_balance` stĺpec. Balance sa **vždy počíta** z `points_credits` mínus `points_spends` (cez `points_consumption` mapping). Pri spende sa konzumujú body od najstaršieho prípisu.
2. **Body expirujú 12 mesiacov od dátumu prípisu, nie od nákupu.** Každý prípis má vlastný `expires_at` timestamp.
3. **Refund vytvára NOVÝ credit s fresh 12-mesačnou platnosťou.** Pôvodne spotrebované body sa neoživujú. (Customer-friendly: ak zákazník mesiac čakal na zamietnutie, nedostane body so zostatkovou expiráciou 11 mesiacov.)
4. **FX kurz je ECB referenčný z prvého dňa mesiaca, ktorého sa import týka.** Nie kurz aktuálny v deň importu. Cache cez `fx_rates` tabuľku.
5. **Floor (zaokruhlenie nadol) sa aplikuje raz, na konci.** Nie per-row. To znamená: agreguj všetky riadky zákazníka v EUR, sčítaj, potom floor.
6. **SAP import preview pred commit-om.** Nič sa nepripisuje pokiaľ admin nestlačí „Potvrdiť import". Hash súboru sa kontroluje proti predošlým importom (deduplication).
7. **Manuálne admin schválenie pre VŠETKY objednávky.** Aj digitálne (kurz, BIM knižnica). Body sa pri vytvorení objednávky odpočítajú ihneď, ale fulfilment (download link, vyskladnenie) až po schválení.
8. **Concurrent spend musí mať lock.** Dve záložky v prehliadači, dve objednávky súčasne — len jedna prejde. Použi `SELECT ... FOR UPDATE` na credits pri checkout transakcii.
9. **Idempotency na importoch.** SHA-256 hash súboru sa ukladá. Druhý upload toho istého súboru = warning a block.
10. **Imports sú purely additive.** Žiadne mazanie predošlých credits pri novom importe. Každý import = nová sada riadkov v `points_credits`.

---

## Akceptačné kritériá (Definition of Done)

Produkt je hotový keď:

- [ ] Admin sa prihlási, nahrá test SAP súbor, vidí preview obrazovku ako v mockupe 07, potvrdí import, body sa pripíšu do <5 sekúnd
- [ ] Demo zákazník (`demo.customer@example.test` / `password`) sa prihlási a vidí dashboard s reálnym balance, expiry callout-om, ledger-om a posledným pohybom
- [ ] Demo zákazník objedná fyzický bonus (s veľkosťou), vidí potvrdenie, dostane email „Objednávka prijatá"
- [ ] Admin vidí objednávku v queue (mockup 06), schváli, zákazník dostane email „Objednávka schválená" + (ak digitálne) download link, body z balance sú odpočítané
- [ ] Admin zamietne inú objednávku s dôvodom, body sa vrátia s **fresh 12-mesačnou platnosťou** (overiť že `expires_at` je dnes + 12 mesiacov, nie zostatkový čas pôvodného prípisu)
- [ ] Cron job `points:expire` vymaže/označí expirované credits každý deň o 02:00 (testovať `Artisan::call('points:expire', ['--date' => '2027-04-15'])`)
- [ ] Všetky scenáre v `TEST_SCENARIOS.md` prechádzajú feature testami
- [ ] `sail pint` bez warnings, `sail test` 100 % zelená, Larastan level 6 bez errors
- [ ] Všetky zákaznícke obrazovky v slovenčine (lang/sk.json), žiadne hardcoded anglické stringy v UI
- [ ] README.md v repo s `make setup` workflow pre nového developera

---

## Záverečné pripomienky

- **Otázky sú lepšie ako predpoklady.** Keď je niečo nejednoznačné, pridaj do PLAN.md otvorenej otázky. Adam radšej odpovedá v texte ako prerábal vec ktorú si zlým tipom postavil zle.
- **Pravidelne update-uj Decisions log v CLAUDE.md.** Každé non-trivial rozhodnutie tam patrí jedným riadkom (dátum + decision + dôvod). Pomáha to ďalším AI session-am pochopiť why behind what.
- **Slovenský jazyk pre user-facing UI, anglický pre code/comments/internal docs.** Diakritiku v slovenských textoch áno (UI nie email).
- **Pri každej commit message uveď aj ktorý milestone z PLAN.md to plní.** Ako napr. `feat(import): SAP file parser with hidden sheet handling [M2.1]`
