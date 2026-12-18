# 006 – Loga plateb jako Blade komponenty, vydání 1.5.0

Stav: done

## Cíl
Balíček dodá loga Comgate, Visa, Mastercard, Apple Pay a Google Pay jako inline SVG Blade komponenty pro světlé i tmavé pozadí. Aplikace pak nemají vlastní kopie log v `public/images/payments`.

## Kontext
- `.ai/rules/package.md`, sekce „Loga plateb“ a výjimka v „Co balíček nedělá“.
- SVG jsou připravená v `resources/svg/`: `comgate-horizontal(-dark)`, `comgate-square(-dark)`, `visa(-white)`, `mastercard`, `apple-pay(-white)`, `google-pay(-white)`. Mastercard je stejný na světlém i tmavém pozadí.
- Dnes v ŘídímTo: `resources/views/components/payments/logos.blade.php` (obrázky z `public/images/payments`, Visa, Mastercard, Comgate s odkazem). Komponenta balíčku ji nahradí (úkol ŘídímTo 144).

## Kroky
1. Provider: `loadViewsFrom(__DIR__.'/../resources/views', 'comgate')` (ověř, že se nepere s existujícím názvem). Bez publikování assetů.
2. Helper `Sloukapetr\ComgateLaravelPackage\Support\Logo` (`final`): `svg(string $name, string $tone = 'light'): string`, vybere soubor (`-white`/`-dark` pro `tone="dark"`, jinak základní), načte s cache v poli, přidá `role="img"`, `aria-label`, `height` podle parametru a `width="auto"` přes atribut `style`. Neznámé logo → `InvalidArgumentException`.
3. Komponenta `<x-comgate::logo name="visa" tone="light|dark" :height="24" />`.
4. Komponenta `<x-comgate::logos tone="light|dark" :methods="['visa','mastercard']" :comgate="true" :height="24" />`:
   - výchozí `methods` = `['visa', 'mastercard']` (povinné podle OP Comgate), volitelně `apple-pay`, `google-pay`;
   - `comgate=true` přidá logo Comgate (`comgate-horizontal`, na tmavém `-dark`) v `<a href="https://www.comgate.eu" target="_blank" rel="noopener">`;
   - kořen `<div>` s předanými atributy (`class` …), mezi logy mezera přes inline `gap` (flex), žádný Tailwind;
   - slot (volitelný) pro text pod logy (text a překlady patří aplikaci).
5. Testy: každé logo v obou tónech, výběr souborů, odkaz na comgate.eu, předání `class`, neznámé logo.
6. README: sekce „Loga plateb“ (použití, povinnost Visa + Mastercard v patičce podle OP Comgate, doporučený text o Comgate do VOP: Comgate a.s. je licencovaná platební instituce pod dohledem ČNB). CHANGELOG `## [1.5.0]`, `RELEASE_NOTES_v1.5.0.md`.

## Nedělat
- Neupravovat SVG. Nepřebarvovat přes CSS.
- Žádné změny API plateb ani webhooků.

## Hotovo, když
- `composer test` a `composer validate --strict` projdou.

## Ruční kroky pro Petra
- Žádné.

## Po dokončení
- Stav v `.ai/tasks/README.md` na done, commit `006: Loga plateb 1.5.0`, push, tag `v1.5.0` a push tagu (postup v `RELEASE_CHECKLIST.md`).

## Zpráva pro Clauda
_Doplněno zpětně 18. 12. 2026._
- **Stav:** done
- **Co je hotové:** Balíček dodá loga Comgate, Visa, Mastercard, Apple Pay a Google Pay jako inline SVG Blade komponenty pro světlé i tmavé pozadí. Aplikace pak nemají vlastní kopie log v public/images/payments. Commity: 006: Loga plateb 1.5.0.
- **Odchylky:** neznámé (doplněno zpětně)
- **Commit:** 9948ee5 006: Loga plateb 1.5.0
