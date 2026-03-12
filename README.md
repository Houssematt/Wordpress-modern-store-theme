# Modern Store Theme - Custom WordPress + WooCommerce

A clean, modern, minimal, and mobile-first eCommerce theme built explicitly for WordPress with deep WooCommerce integration.

## 🎨 Design Philosophy
This theme is built following a strict design system focusing on:
- High-quality product imagery
- Crisp typography (Playfair Display for headings, Inter for UI text)
- A minimal color palette (Primary black, light gray secondary, and a gold/blue accent)
- Seamless mobile responsiveness

## 🛠 Features
- **WooCommerce Ready**: Custom hooks and CSS grid overrides applied directly to WooCommerce components (`woocommerce/archive-product.php` and `woocommerce/single-product.php` logic handled via CSS).
- **Custom Homepage Template**: A `front-page.php` featuring a Hero section, Featured Categories, Recent Products, Brand Story, and a Newsletter signup layout.
- **Widgetized Footer**: 3 separate footer widget areas configurable via the WordPress Customizer.
- **No Page Builders Required**: Pure, lightweight HTML/CSS/PHP ensuring blazing fast load speeds out of the box.

## 🚀 Installation Instructions
1. Download or clone this repository to your local machine:
   ```bash
   git clone https://github.com/Houssematt/Wordpress-modern-store-theme.git
   ```
2. Compress the folder into a `.zip` file.
3. In your WordPress Admin Dashboard, navigate to **Appearance > Themes > Add New > Upload Theme**.
4. Select the `.zip` file and click **Install Now**.
5. Once installed, click **Activate**.

*Note: Ensure the WooCommerce plugin is installed and activated for the store functionality to work.*

## 📂 File Structure
```text
modern-store-theme/
├── style.css           # Theme registration, CSS Variables, and global styling
├── functions.php       # Theme setup, enqueues, and WooCommerce hook overrides
├── header.php          # Global site header, sticky navigation, and cart icon
├── footer.php          # Global site footer and widget areas
├── index.php           # The fallback template file
└── front-page.php      # Custom homepage layout
```

## 🤝 Contribution
Feel free to fork this repository, submit Pull Requests, or open Issues to suggest improvements to the theme scaffolding!
