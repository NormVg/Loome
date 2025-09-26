# Loome - Fashion E-commerce Website

A beginner-level multi-page e-commerce website for selling fashion clothes built with HTML, CSS, JavaScript, and PHP.

## Features

- **Product Catalog**: Browse fashion items across different categories (tops, dresses, shoes, accessories)
- **Shopping Cart**: Add, update, and remove items from cart
- **Search & Filter**: Search products by name/description and filter by category
- **Order Management**: Place orders and view order history
- **Responsive Design**: Modern, minimal fashion-influenced design
- **Session-based Cart**: Cart persists during browsing session

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6)
- **Backend**: PHP (procedural)
- **Data Storage**: JSON files (products.json, orders.json)
- **Styling**: Custom CSS with modern minimal design
- **No Frameworks**: Pure vanilla code as requested

## Project Structure

```
Loome/
├── index.php              # Home page with featured products
├── shop.php               # Product listing with filters
├── product.php            # Product detail page
├── cart.php               # Shopping cart
├── checkout.php           # Checkout form
├── order_confirmation.php # Order confirmation page
├── orders.php             # Order history
├── cart_count.php         # AJAX endpoint for cart count
├── style.css              # Main stylesheet
├── script.js              # JavaScript functionality
├── db/
│   ├── products.json      # Product data
│   └── orders.json        # Order data
├── images/                # Product images
└── README.md              # This file
```

## Setup Instructions

### Prerequisites

- PHP 7.4 or higher
- Web server (Apache, Nginx, or PHP built-in server)
- No database required (uses JSON files)

### Installation

1. **Clone or download** the project files to your web server directory

2. **Set permissions** (if needed):
   ```bash
   chmod 755 db/
   chmod 644 db/*.json
   chmod 755 images/
   chmod 644 images/*
   ```

3. **Start the web server**:

   **Option A: PHP Built-in Server (Recommended for testing)**
   ```bash
   cd /path/to/Loome
   php -S localhost:8000
   ```

   **Option B: Apache/Nginx**
   - Place files in your web root directory
   - Ensure PHP is enabled
   - Access via your domain/IP

4. **Access the website**:
   - Open your browser
   - Navigate to `http://localhost:8000` (if using PHP built-in server)
   - Or your configured domain/IP

### Testing the Website

1. **Browse Products**: Visit the home page to see featured products
2. **Shop**: Use the shop page to browse all products with filters
3. **Add to Cart**: Click on any product to view details and add to cart
4. **Manage Cart**: Update quantities or remove items from cart
5. **Checkout**: Fill out the checkout form to place an order
6. **View Orders**: Check your order history on the orders page

## Sample Data

The website comes with 10 sample fashion products across 4 categories:
- **Tops**: T-shirts, jackets, shirts
- **Dresses**: Summer dresses, formal dresses, maxi dresses
- **Shoes**: Sneakers, boots
- **Accessories**: Bags, jewelry


## Customization

### Adding Products

1. Edit `db/products.json`
2. Add new product objects with required fields:
   ```json
   {
     "id": 11,
     "name": "Product Name",
     "price": 99.99,
     "description": "Product description",
     "category": "category_name",
     "image": "image-filename.jpg",
     "stock": 10,
     "timestamp": "2025-01-25 12:00:00"
   }
   ```
3. Add corresponding image file to `images/` folder

### Styling

- Edit `style.css` to customize colors, fonts, and layout
- The design uses a neutral color palette (black, white, beige, grey)
- Accent color is red (#e74c3c) for prices and highlights

### Functionality

- Edit `script.js` for JavaScript functionality
- Edit PHP files for backend logic
- All code is procedural PHP as requested

## Browser Compatibility

- Modern browsers (Chrome, Firefox, Safari, Edge)
- Responsive design works on mobile devices
- JavaScript required for cart functionality

## Notes

- Cart data is stored in PHP sessions (temporary)
- Order data is permanently stored in `db/orders.json`
- No real payment processing (demo only)
- All images are placeholder images with product names
- Code is written in beginner-friendly style without frameworks

## Troubleshooting

**Images not displaying**: Check that image files exist in `images/` folder and filenames match `products.json`

**Cart not working**: Ensure PHP sessions are enabled and `db/` folder is writable

**Orders not saving**: Check that `db/orders.json` is writable by the web server

**Styling issues**: Clear browser cache and ensure `style.css` is loading correctly

## License

This project is for educational purposes. Feel free to modify and use as needed.
