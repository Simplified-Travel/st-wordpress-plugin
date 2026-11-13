# st-wordpress-plugin

WordPress plugin that adds the Simplified Travel plan builder to a site. It bundles the built widget from
[st-frontend-sdk](https://github.com/Simplified-Travel/st-frontend-sdk) (a pinned release, no CDN).

Status: not started. The decisions so far, and the open questions, are in
[docs/design-notes.md](docs/design-notes.md).

## Widget version

The widget file is `assets/plan-widget.js`, downloaded from an SDK release (`gh release download vX.Y.Z -R
Simplified-Travel/st-frontend-sdk`). The pinned version and its sha256 will be recorded when the build script exists.
