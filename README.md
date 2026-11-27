# Shaban Skeleton Loader

Automatic skeleton loading screen for WordPress. Every text line, image, video, iframe, button and background image on the page is measured in the browser and replaced by a placeholder of the exact same size and position until the page has loaded.

- Plugin on WordPress.org: https://wordpress.org/plugins/shaban-skeleton-loader/
- Author: [sitebyshaban](https://profiles.wordpress.org/sitebyshaban/)
- License: GPL-2.0-or-later

## Structure

```
shaban-skeleton-loader.php   main plugin file (headers, bootstrap)
includes/                    settings, front end, rating, admin classes
admin/                       dashboard view, CSS, JS
assets/                      front-end CSS/JS and the dashboard icon
languages/                   translation template (.pot)
readme.txt                   WordPress.org readme (the source of truth for the plugin page)
.wordpress-org/              store icon, banners, screenshots (not shipped inside the plugin)
.github/workflows/           deploy, assets update, Plugin Check
```

## Releasing a new version

1. Update the version in **three** places: `Version:` and `SBSL_VERSION` in `shaban-skeleton-loader.php`, and `Stable tag:` in `readme.txt`. Add a changelog entry in `readme.txt`.
2. Commit and push to `main`.
3. Tag and push the tag. The tag name must match the version:

   ```bash
   git tag 1.0.1
   git push origin 1.0.1
   ```

4. The **Deploy to WordPress.org** workflow publishes it to the WordPress.org SVN repository.

Edits to `readme.txt` or `.wordpress-org/` on `main` update the plugin page and images without a new version (the **assets** workflow).

Before tagging you can run the **Deploy** workflow manually from the Actions tab for a dry run.

## One-time setup

1. Get the plugin approved on WordPress.org (submit the zip at https://wordpress.org/plugins/developers/add/).
2. In this GitHub repo: **Settings > Secrets and variables > Actions**, add `SVN_USERNAME` and `SVN_PASSWORD` (your WordPress.org username and password).
3. Tag your first release (`1.0.0`).

## Local development

Copy or symlink the folder into `wp-content/plugins/shaban-skeleton-loader`. No build step is needed.
