# Product Management Test

Repository: https://github.com/devanshi2023/product-management-coalition-technologies-test.git

This is a Laravel product management test project. It allows users to add and edit products using Ajax. Product data is saved in a JSON file.

## Features

- Add product name, quantity in stock, and price per item
- Save product data in `storage/app/products.json`
- Display submitted products in a table
- Show date time submitted
- Calculate total value as `quantity * price`
- Show grand total of all product values
- Edit existing product rows
- Uses Laravel, PHP, Bootstrap, jQuery, Ajax, HTML, CSS, and JSON

## Setup

## Version

- PHP: 8.3.29
- Laravel: 13.11.2

Clone the repository:

```bash
git clone https://github.com/devanshi2023/product-management-coalition-technologies-test.git
cd product-management-test
```

Install dependencies:

```bash
composer install
```

Run the project:

```bash
php artisan serve
```

Open in browser:

```text
http://127.0.0.1:8000
```

## Working Demo

Google Drive link: https://drive.google.com/file/d/1hcsHBQfNvFaR19mWg087a0QZltg6NN56/view?usp=sharing

## Notes

- No database setup is required.
- The project uses `storage/app/products.json` for storing products.
- The `.env` file is included for direct setup.
- If needed, make sure the `storage` folder has write permission.
