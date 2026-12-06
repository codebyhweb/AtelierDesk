# AtelierDesk

> Design-to-tailoring workflow for fashion studios.

`PHP 8.3` · `JavaScript` · `React Native`

---

## Overview

AtelierDesk connects a fashion studio's design work to its measurements, orders and production. The
web dashboard runs the studio; the mobile app lets tailors capture measurements and update order status
on the shop floor.

## Features

- Design briefs and style library
- Customer measurements with reusable templates
- Order pipeline from intake to delivery
- Mobile capture for tailors

## Tech Stack

- PHP 8.3
- JavaScript
- React Native

## Project Structure

```
AtelierDesk/
├── `website/` — studio dashboard and API
├── `mobile/` — tailor mobile app
├── `flyers/` — brand assets
```

## Getting Started

```bash
git clone https://github.com/codebyhweb/AtelierDesk
```

```
cd website && cp .env.example .env && php migrations.php
```

## Configuration

Secrets are never committed. Copy `.env.example` to `.env` and supply your own values.



## License

MIT — see [LICENSE](LICENSE).

---

Built by [CodeByHWeb](https://github.com/codebyhweb).
