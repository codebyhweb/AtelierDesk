# AtelierDesk Mobile 📱

React Native app built with **Expo SDK 54** (React Native 0.81, React 19, expo-router v6, TypeScript).

The backend lives in the sibling [`website/`](../website) folder — that's where the web app **and the JSON API** live (NexaPHP, PHP 8).

## Stack

| Tool         | Version    |
| ------------ | ---------- |
| Expo         | ~54.0.35   |
| React Native | 0.81.5     |
| React        | 19.1.0     |
| Router       | expo-router ~6.0.24 |
| Language     | TypeScript (strict) |

## Getting started

```bash
cd mobile
npm install
```

### Run the app

```bash
npx expo start            # dev server + QR code for Expo Go
npm run android           # Android emulator
npm run ios               # iOS simulator (macOS only)
npm run web               # run in the browser
```

Scan the QR code with **Expo Go** or launch a development build / emulator from the dev server output.

### Useful scripts

- `npm run reset-project` — move starter code to `app-example/` and start with a blank `app/`
- `npm run lint` — run ESLint (`eslint-config-expo`)

## Talking to the backend (website/)

The mobile app calls the AtelierDesk API that will live in `website/`. The API
base URL is resolved in [`constants/config.ts`](constants/config.ts):

1. `EXPO_PUBLIC_API_URL` env var (highest priority, inlined at build time)
2. `app.json` → `expo.extra.apiUrl`
3. Dev host auto-derived from Expo (`hostUri`) with the PHP port `7272` — so a
   physical device / emulator reaches your dev machine automatically
4. Fallback: `https://atelierdesk.hwebtechnologies.com`

Use the typed client in [`lib/api.ts`](lib/api.ts) for all requests:

```ts
import { api } from '@/lib/api';

const customers = await api.get<Customer[]>('/app/customers');
```

> The PHP app currently serves web routes; JSON endpoints are being built in
> `website/`. Point them at the routes defined in `website/routes/web.php`.

## Project structure

```
mobile/
  app/                    # expo-router file-based routes
    (auth)/               # auth flow: welcome(/), login, signup, forgot-password, verify, setup
    (tabs)/               # main app: Home, Orders, Clients, Pay, More
    _layout.tsx           # root stack + brand font loading
    modal.tsx
  components/
    ui/                   # design system: button, text-field, card, logo, chip, avatar, screen…
    placeholder-screen.tsx
  constants/
    theme.ts              # AtelierDesk brand palette + semantic colors
    typography.ts         # font families + type scale
  hooks/
  lib/                    # api client
  assets/
```

## Design system

Converted from the AtelierDesk brand book:

- **Colours** — Iris `#0E7A66`, Ink `#1C1A22`, Terracotta `#C0714A`, Paper `#FAF8F5`,
  Slate `#6B6672`, Line `#E9E5DF`, plus status tones (paid / due / overdue)
- **Type** — Instrument Serif (headlines), Space Grotesk (UI/numbers), Manrope (body)
- **Components** — `Button`, `TextField`, `Card`, `StatusChip`, `Avatar`, `Logo`/`LogoBadge` (the stitch mark), `Screen`

## Learn more

- [Expo documentation](https://docs.expo.dev/)
- [Expo Router](https://docs.expo.dev/router/introduction)
- [Expo Go](https://expo.dev/go)
