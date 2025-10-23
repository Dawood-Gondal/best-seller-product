# M2Commerce: Magento 2 Best Seller Widget

This Magento 2 module adds a **Best Seller Products Widget** that allows store owners to display top-selling products anywhere on their store (homepage, category pages, CMS pages, etc.).  
The widget dynamically fetches the products with the highest sales quantity and presents them in a clean grid layout.  
It also includes an **Enable/Disable** option from admin configuration to easily control the module visibility.

---

## Features

- Display best-selling products as a widget.
- Dynamically fetches products with the highest `qty_ordered` from sales data.
- Fully compatible with Magento’s **widget system**.
- Built-in **Enable/Disable toggle** from **Stores > Configuration > M2Commerce Settings > Best Seller Widget**.
- Responsive grid layout using Tailwind CSS utility classes.
- Easy to customize via template `widget/bestsellerproduct.phtml`.
- Works seamlessly with Magento **2.4.7** and **PHP 8.3+**.

---

## Configuration

You can control the module visibility from the admin panel:

**Admin Path:**  
`Stores > Configuration > M2Commerce Settings > Best Seller Widget > Enable Module`

| Setting | Description |
|----------|--------------|
| **Enable Module** | Turns the widget on or off globally |
| **Widget Options** | Configure product count, image width/height, and title directly while adding widget |

---

##  Widget Usage

1. Go to: **Content → Widgets → Add Widget**
2. Choose:
    - **Type:** Best Seller Widget
    - **Design Theme:** Your current theme
3. In **Widget Options**, configure:
    - Number of products to display
    - Image width and height
    - Widget title (optional)
4. Select where you want to display it (e.g., homepage, CMS block, etc.).
5. Save and clear cache.

---

##  Screenshots

![best.png](Screenshots/best.png)
![best1.png](Screenshots/best1.png)
---

##  Installation

You can download or clone this module under the following directory:
```
app/code/M2Commerce/BestSellerWidget
```

Then run the following Magento CLI commands:

```
php bin/magento module:enable M2Commerce_BestSellerWidget
php bin/magento setup:upgrade
php bin/magento setup:di:compile
php bin/magento cache:flush
php bin/magento indexer:reindex
```
