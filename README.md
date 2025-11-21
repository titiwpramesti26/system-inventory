# Dormitory Cleaning Inventory System

This project is an inventory management system for cleaning supplies in a dormitory. It allows for tracking stock entries, daily usage, and item requests from residents. Additionally, it provides a monthly usage report to help manage supplies effectively.

## Features

- **Stock Entry**: Add new stock entries for cleaning supplies.
- **Daily Usage Tracking**: Record daily usage of cleaning supplies.
- **Item Requests**: Residents can request cleaning supplies.
- **Monthly Usage Report**: Generate reports on the usage of cleaning supplies.

## Installation

1. Clone the repository:
   ```
   git clone <repository-url>
   ```

2. Navigate to the project directory:
   ```
   cd dormitory-cleaning-inventory
   ```

3. Install dependencies:
   ```
   composer install
   ```

4. Set up the environment file:
   ```
   cp .env.example .env
   ```

5. Generate the application key:
   ```
   php artisan key:generate
   ```

6. Run migrations to set up the database:
   ```
   php artisan migrate
   ```

7. (Optional) Seed the database with initial data:
   ```
   php artisan db:seed
   ```

8. Start the development server:
   ```
   php artisan serve
   ```

## Usage

- Access the application in your web browser at `http://localhost:8000`.
- Use the navigation to manage items, stock entries, daily usages, and item requests.

## Contributing

Contributions are welcome! Please open an issue or submit a pull request for any improvements or features.

## License

This project is licensed under the MIT License. See the LICENSE file for details.