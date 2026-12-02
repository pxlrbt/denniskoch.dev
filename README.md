# denniskoch.dev

This is my personal playground and runs on a simple, plain PHP implementation.

## Deployment

The site is auto-deployed on push through Ploi.io deployment.

### Wally

The Ploi deploy script clones the [Wally](https://git.pxlrbt.de/dkoch/wally) editor into `public/apps/wally/` (gitignored). Push to Wally's `main` and redeploy this site to update it.

For local development, link your checkout:

```sh
mkdir -p public/apps
ln -s ~/wally public/apps/wally
```

## Get started

### Install dependencies

```sh
npm install
```

### Start developing

```sh
npm run dev
```

## Credits

__Author:__ [Dennis Koch](hey@denniskoch.dev)
