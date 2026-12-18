# Pravidla pro vývoj balíčku comgate-laravel-package

Balíček: `sloukapetr/comgate-laravel-package`, namespace `Sloukapetr\ComgateLaravelPackage`. Univerzální Laravel balíček pro Comgate Merchant REST API v2.0 a Status API. Podpora PHP `^8.2`, Laravel 11, 12 a 13.

Dokumentace Comgate: https://apidoc.comgate.cz/api/rest/, https://apidoc.comgate.cz/push-notifikace, https://apidoc.comgate.cz/stavy-plateb, https://apidoc.comgate.cz/zabezpeceni, https://help.comgate.eu/docs/opakovane-platby

## Struktura (drž se jí)
- `src/ComgateService.php` – jediná transportní vrstva. Všechna HTTP volání jdou přes `request()` / `statusRequest()`. Nevytvářej paralelního klienta.
- `src/Data/` – typované DTO (`CreatePayment`, `RecurringCharge`, `RefundRequest`, `CreatedPayment`, `ComgatePaymentStatus`, `ComgateWebhookNotification`, `ComgatePaymentAvailability`).
- `src/Enums/PaymentStatus.php` – jediné mapování stavů Comgate.
- `src/Support/` – `PaymentAmount`, `PaymentLabel`, `ReturnUrl`.
- `src/Exceptions/` – vše dědí z `ComgateRequestException` (kromě validačních výjimek payloadu).
- `src/Http/Controllers/ComgateWebhookController.php` – webhook.
- `src/Fakes/ComgateFake.php` – `Comgate::fake()`. Dědí z `ComgateService` a přepisuje jen `request()`.
- `tests/` – kontrakt chování (PHPUnit + Orchestra Testbench).

## Veřejné API a kompatibilita
- Veřejné API = facade `Comgate`, veřejné metody `ComgateService`, DTO, enumy, výjimky, události, config klíče.
- Dodržuj SemVer. Změna chování nebo signatury veřejného API = major verze, nebo nová volba v configu s výchozím chováním a záznamem v Upgrade Notes. Když si nejsi jistý, zeptej se Petra.
- Každá nová veřejná metoda: PHPDoc na facade (`@method`), odkaz na sekci dokumentace Comgate, test, README, `CHANGELOG.md` (sekce Unreleased).
- Stávající pole-based metody (`createPayment(array)` …) zůstávají kvůli kompatibilitě. Nové věci stav typově (DTO).
- `declare(strict_types=1);`, `final` u nových tříd, které nejsou určené k dědění, `readonly` vlastnosti u DTO.

## Comgate
- Částky jsou vždy `int` v haléřích/centech. Žádné `float` ve výpočtech (`getPriceInMainUnit()` je jen pro zobrazení).
- `label` max 16 znaků (`PaymentLabel`), návratové URL přes `ReturnUrl` (zachovat `${id}` a `${refId}`).
- Kontroluj `code` v odpovědi i při HTTP 200 (`guardAgainstApiError`). Nové chybové kódy mapuj v `mapApiException()` na konkrétní výjimku.
- `redirect` URL neparsovat ani neupravovat.
- Stav platby rozhoduje status API (`findPayment()`). Data z webhooku jsou jen spouštěč.
- `secret` se nesmí dostat do logů, výjimek ani do payloadu událostí a DTO, které balíček předává aplikaci.
- Webhook vrací 2xx jen při úspěchu. Při dočasné chybě (Comgate nedostupný) vrátit 5xx, Comgate notifikaci zopakuje.
- Opakované platby: balíček jen strhává (`chargeRecurring()`), plán, období, souhlasy a doklady patří do aplikace. Každé stržení má nový `refId`.

## Loga plateb (od 1.5.0)
- Zdroj: balík log Comgate „Loga komplet 11_2024“ a https://help.comgate.eu/docs/loga-a-udaje-na-webu. SVG v `resources/svg/` připravil Claude (oříznutý viewBox, bez stylů). Ručně neupravovat.
- Podle obchodních podmínek Comgate musí být v patičce webu loga Visa a Mastercard. Doporučeno logo Comgate s odkazem na https://www.comgate.eu a případně Apple Pay a Google Pay.
- Loga se nepřebarvují. Pro tmavé pozadí jsou soubory `*-white` / `*-dark` (Apple Pay a Google Pay bílé verze: bílý text, „G“ v Google Pay zůstává barevné).
- SVG inline, bez publikování assetů a bez `<img>`.

## Co balíček nedělá
- Žádné UI, Blade ani Livewire. Jediná výjimka: loga plateb (`resources/svg/`, komponenty `<x-comgate::logos>` a `<x-comgate::logo>`, úkol 006). Jen vykreslení log, žádná logika plateb, žádný Tailwind ani daisyUI.
- Žádné migrace a modely objednávek nebo předplatného (stav plateb drží aplikace). Pokud by to někdy mělo přibýt, jen jako volitelná vrstva po dohodě s Petrem.
- Žádné odkazy na konkrétní aplikaci (it-elektro, ŘídímTo).

## Testy
- Po každé změně `composer test`. Všechny testy musí projít.
- HTTP vrstva přes `Http::fake()`, žádná skutečná volání Comgate.
- Nová veřejná metoda nebo okrajový případ = cílený test.
- Testy pojmenovávej `test_…` v duchu existujících testů (PHPUnit, ne Pest).

## Vydání
- Postup v `RELEASE_CHECKLIST.md`. Release notes do `RELEASE_NOTES_vX.Y.Z.md`.
- `composer validate --strict` musí projít.
- Po úkolu commit, push a tag dělá Cursor sám (rozhodnutí Petra 14. 12. 2026).

## Zpráva pro Clauda
- Po dokončení úkolu, nebo když se zastavíš, připiš na konec jeho souboru `.ai/tasks/NNN-*.md` sekci `## Zpráva pro Clauda` a dej ji do commitu úkolu (při zastavení do commitu `NNN: zastaveno – zpráva pro Clauda`, jen soubor zadání, a push).
- Obsah v bodech, krátce: **stav** (hotovo / zastaveno), **co je hotové**, **odchylky** od zadání nebo návrhu a proč, **otázky pro Petra**, **nové chyby** (`BNNN`), **commit** (hash).
- Claude zprávu čte sám při kontrole bloku. Petr nic nepřeposílá.
