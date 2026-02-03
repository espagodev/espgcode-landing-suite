# espgcode/landing-suite

Landing page builder suite for Laravel (admin UI + configurable components).

## Included (Step 1)

- **Sliders**
- **Slides** builder (wizard: Image & Button, Title, Sub Title, Description) with **final Save**.

## Install

See: `docs/INSTALL.md`

## Configure

Publish config:

```bash
php artisan vendor:publish --tag="espgcode-landing-suite-config"
```

Key options in `config/landing-suite.php`:

- `route_prefix` (default `admin/landing`)
- `middleware` (default `['web','auth']`)
- `layout` (default `layouts.app`)
- `uploads.disk` (default `public`)
- `uploads.dir` (default `landing/slides`)

---

Vendor: **espgcode**
