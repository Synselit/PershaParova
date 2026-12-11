# Перша Парова

Неофіційний демонстраційний сайт для детейлінг-студії у Рівному. Підготовлено для презентації власнику. Запис відбувається безпосередньо телефоном або через Instagram. Сайт працює без сторонніх скриптів, зовнішніх шрифтів і платних сервісів.

## Локальний запуск

Потрібен PHP 8.1 або новіший. JavaScript працює без збірки та бібліотек.

```sh
php -S 127.0.0.1:8080 -t public
```

Відкрийте [локальний сайт](http://127.0.0.1:8080/). Для PHP-хостингу вказуйте `public/` як корінь сайту. Демонстраційний режим додає метатег `noindex, nofollow, noarchive` у двох збірках і заголовок `X-Robots-Tag` у PHP-версії.

## Статична версія та GitHub Pages

```sh
php scripts/build-static.php
php -S 127.0.0.1:8081 -t dist
```

Відкрийте [статичний сайт](http://127.0.0.1:8081/). У `dist/` має бути лише згенерована копія. Скрипт використовує той самий PHP-рендерер, копіює локальні ресурси та створює `index.html` і `.nojekyll`. Відносні URL дозволяють розмістити сайт під адресою репозиторію.

Workflow `PHP and GitHub Pages` перевіряє PHP, JavaScript і збірку на push та pull request. Публікація вимагає ручного запуску з основної гілки після вибору **Settings → Pages → Source → GitHub Actions**. Для демо лишайте `noindex`. Опублікований сайт із таким метатегом усе одно доступний за прямим посиланням.

## Архітектура

| Шлях | Призначення |
| --- | --- |
| `content/site.php` | Єдине джерело текстів, контактів, описів послуг, FAQ, підписів і посилань |
| `app/ContentRepository.php` | Контракт читання даних для PHP-сторінки та статичної збірки |
| `app/PhpContentRepository.php` | Реалізація контракту на основі файлу з контентом |
| `app/render.php`, `views/` | Рендерер, розділи та спільні компоненти |
| `public/` | Вебкорінь, CSS, JavaScript, оптимізовані зображення |
| `scripts/build-static.php` | Генератор статичної версії |
| `.github/workflows/pages.yml` | Перевірки та ручна публікація GitHub Pages |

Коли з’явиться CMS, репозиторій на PDO/MySQL може повертати той самий масив опублікованого контенту через `ContentRepository::getSite()`. Шаблони вже отримують контент через цей контракт. Для адмінпанелі варто додати окремий потік редагування й публікації, серверну валідацію та автентифікацію. Статичну версію можна генерувати з опублікованого знімка контенту. Підключення до MySQL та адмінпанель залишено для окремої реалізації.

## Джерела

Дані звірено 11 грудня 2026 року. Адресу **Рівне, вул. Князя Володимира, 72Б** і телефон **+380 98 030 9900** підтверджують відкриті каталоги. Loca також публікує посилання на профіль `@pershaparova`. Сторінка Instagram може вимагати вхід. Розклад на суботу різниться між джерелами, тому сайт пропонує уточнити години телефоном.

- Адреса, номер, перелік послуг і посилання на Instagram. [Loca](https://loca.in.ua/persha-parova-rivne/) · [List.in.ua](https://list.in.ua/%D0%A0%D1%96%D0%B2%D0%BD%D0%B5/%D0%9F%D0%B5%D1%80%D1%88%D0%B0-%D0%BF%D0%B0%D1%80%D0%BE%D0%B2%D0%B0)
- Опубліковані відгуки, на які веде сайт. [ТОП 20](https://top20.ua/rv/dom-i-byit/prachechnyie-himchistki/pervaya-parovaya-himchistka.html) · [e-Gov](https://e-gov.in.ua/transport/rivne/persha-parova/)
- Джерело з іншим часом закриття в суботу. [BizKontakte](https://www.bizkontakte.com/UA/%D0%BF%D0%B5%D1%80%D1%88%D0%B0-%D0%BF%D0%B0%D1%80%D0%BE%D0%B2%D0%B0-098-030-9900)
- Формат посилання для побудови маршруту. [Google Maps URLs](https://developers.google.com/maps/documentation/urls/get-started)

## Зображення

Усі ілюстрації створено для концепту вбудованим ImageGen. Публічна версія містить вісім оптимізованих WebP у `public/assets/images/`, включно з мобільним кадруванням головного фото та двома вирізами з однієї демонстраційної композиції фари. Перед офіційним запуском узгодьте з власником брендове оформлення та підготуйте погоджені фото робіт.

<details>
<summary>Промпти ImageGen</summary>

- **`hero.webp, hero-mobile.webp`** · Generate a single cinematic photoreal editorial photograph, 3:2 landscape, for a premium automotive detailing website hero. Graphite-black low modern German-inspired sports coupe with slim white daytime running lights, front three-quarter angle looking toward left, occupies the right two-thirds of the photo, car entirely within frame horizontally with its front nose starting at 38% x, wheels and front near bottom at about 82% height. A real dark industrial detailing bay, satin concrete, beams and several suspended diagonal large cool-white workshop strip lights across the upper right, only soft subtle steam behind the right rear of the car. Dark near-black negative space across the entire left 34% for overlaid design. Contemporary luxury automotive campaign with realistic lens and glossy paint reflections, dramatic cool steel grayscale with only a muted teal tint, detailed bright silver highlights, contrast. No readable text, no badge/logo, no number plate, no watermark, no edges/borders. One scene.
- **`polish.webp`** · Single photoreal landscape 3:2 editorial photo in a real dark detailing workshop: close view, a technician's two black nitrile gloved hands holding a compact black dual-action machine polisher against the curved graphite front fender of a sports car; pure soft cool white strip lights on wet-looking glossy paint, dust-free, subtle teal tint, realistic craft commercial automotive photography, subject fills center of frame, no branding, text, people faces, watermark or borders.
- **`interior.webp`** · Single photoreal landscape 3:2 luxury automotive detailing photograph. Angle into the open driver's door across sculpted black leather seat and dark leather cabin of upscale European sports coupe with thin cool white highlights, leather stitching, and a technician's single black gloved hand brushing seat seam with a short black detailing brush. Quiet desaturated graphite tones and muted warm trim, strong clear editorial composition, no branding, text, watermark or borders.
- **`steam.webp`** · Single photoreal landscape 3:2 cinematic automotive editorial photograph, low-angle close-up of black alloy sports car wheel and dark graphite fender on the left and black nitrile-gloved detailer's hand holding a short steamer nozzle from right, wisps of backlit white steam across the middle, clean workshop environment, muted steel tones and quiet teal tint, no branding, text, watermark, or borders.
- **`headlight-before.webp, headlight-after.webp`** · Create a single photoreal landscape 3:2 image depicting a conceptual before-and-after car headlight restoration comparison. Exactly two equal-width panels edge to edge (no border or labels), each panel is an IDENTICAL closeup photo/crop of the front driver headlight of a graphite sports coupe, at identical angle, distance, scale and lighting. Center the whole wide angular headlight within each half of the canvas. Left panel shows mildly yellowed hazy oxidized cloudy lens surface. Right panel shows the very same headlight with clear lens and recognizable crisp inner LED structure, dark metallic paint, neutral workshop light, same background and viewing angle. Slight camera depth of field, no graphical separator, no text, no logo, no typography, no watermark. Both panels independently usable as crops.
- **`finish.webp`** · Single photoreal 3:2 landscape editorial close-up for premium car detailing website, atmospheric dark real garage with a close gloved hand laying a plush pale gray folded microfiber towel across the rear quarter panel of graphite black European sports coupe, rear red taillight only slightly glowing at lower left, long soft white rectangular workshop lights reflect as crisp arcs across the wet gloss paint. Interesting diagonal composition, close tactile textures and no head or face. Dark graphite neutral desaturated palette, realistic candid automotive process photography, not a mockup, no lettering, logos, watermark, borders.

</details>

## Локальні перевірки

```powershell
Get-ChildItem app,content,public,scripts,views -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
node --check public/assets/site.js
php scripts/build-static.php
```

Перевірте докладні описи всіх послуг, меню, посилання для запису та маршруту, FAQ, зміну значень повзунка клавіатурою й перетягуванням, навігацію та закриття галереї. На вузькому екрані перевірте фіксовану кнопку запису, а за вимкненого JavaScript — меню, обидва фото порівняння, прямі посилання на зображення й розкривні описи.
