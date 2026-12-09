# Asset sources

TokAPedia uses five local product photos and an original shopping-bag wordmark. Product names, descriptions and prices are demonstration content for a general e-commerce catalogue.

| Local file | Photo source |
| --- | --- |
| `public/assets/products/headphones.jpg` | [Headphones photograph, Unsplash](https://images.unsplash.com/photo-1505740420928-5e560c06d30e) |
| `public/assets/products/hoodie.jpg` | [Grey hoodie photograph, Unsplash](https://images.unsplash.com/photo-1556821840-3a63f95609a7) |
| `public/assets/products/keyboard.jpg` | [Keyboard photograph, Unsplash](https://images.unsplash.com/photo-1587829741301-dc798b83add3) |
| `public/assets/products/desk-lamp.jpg` | [Desk lamp photograph, Unsplash](https://images.unsplash.com/photo-1507473885765-e6ed057f782c) |
| `public/assets/products/notebook.jpg` | [Notebook photograph, Unsplash](https://images.unsplash.com/photo-1531346878377-a5be20888e57) |

The photos were downloaded as 800 x 800 JPEG assets for local use. See the [Unsplash license](https://unsplash.com/license). They illustrate the demo products; they do not claim a manufacturer partnership.

`public/assets/brand/tokapedia-logo.svg` and `tokapedia-icon.svg` are original local SVG artwork: a shopping bag, check mark and TokAPedia wordmark. The interface uses system fonts and a consistent green palette. The footer contains only the TokAPedia logo and copyright line, with no decorative product imagery.

The existing local Bootstrap 5.3.9 CSS and bundle remain in `public/assets/bootstrap/css/bootstrap5.min.css` and `public/assets/bootstrap/js/bootstrap5.bundle.min.js`. Bootstrap is distributed under its [MIT license](https://github.com/twbs/bootstrap/blob/main/LICENSE). No runtime asset requires a CDN, external font, or temporary source folder.
