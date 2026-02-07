# Tocaan E-commerce API

E-commerce backend focusing on order management and extensible payment processing.

## Setup Instructions

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & NPM

### Installation Steps

1.  **Clone the repository:**

    ```bash
    git clone <repository-url>
    cd tocaan
    ```

2.  **Install dependencies:**

    ```bash
    composer install
    npm install
    ```

3.  **Environment Setup:**

    ```bash
    cp .env.example .env
    php artisan key:generate
    php artisan jwt:secret
    ```

4.  **Database Configuration:**
    The project is configured to use SQLite by default.

    ```bash
    php artisan migrate --seed
    ```

    > [!NOTE]
    > If the SQLite file is not automatically created by the `migrate` command, you can create it manually using `touch database/database.sqlite` and then run the migration command again.

5.  **Start the Application:**

    ```bash
    composer run dev
    ```

## API Documentation

The project uses [Scramble](https://scramble.dedoc.co/) for automated API documentation.

- **Route:** `/docs/api`.

## Payment Gateway Extensibility

The payment system is designed with the **Strategy Pattern** to allow easy integration of new payment methods without modifying core business logic.

### How it works:

1. **Interface:** Every gateway must implement the `App\Services\Payments\PaymentGatewayInterface`.
2. **Implementation:** Specific gateways (e.g., `CreditCardGateway`, `PayPalGateway`) are located in `app/Services/Payments/Gateways`.
3. **Manager:** The `PaymentGatewayManager` resolves the appropriate gateway based on the `PaymentMethodEnum`.

### Adding a new Gateway:

1. **Create the Gateway Class:**
   Create a new class in `app/Services/Payments/Gateways` implementing `PaymentGatewayInterface`.

    ```php
    namespace App\Services\Payments\Gateways;

    use App\Models\Order;
    use App\Services\Payments\PaymentGatewayInterface;

    class InstaPayGateway implements PaymentGatewayInterface
    {
        public function process(Order $order, float $amount): array
        {
            // Integration logic here

            return [
                'success' => true,
                'transaction_id' => 'IP-'.uniqid(),
                'error' => null,
            ];
        }
    }
    ```

2. **Update the Enum:**
   Add the new method to `App\Enums\PaymentMethodEnum`.

    ```php
    enum PaymentMethodEnum: int
    {
        case CreditCard = 1;
        case PayPal = 2;
        case InstaPay = 3; // Add this
    }
    ```

3. **Register in Manager:**
   Register the new gateway in the `getGateway` method of `PaymentGatewayManager`.
    ```php
    return match ($method) {
        PaymentMethodEnum::CreditCard => new CreditCardGateway,
        PaymentMethodEnum::PayPal => new PayPalGateway,
        PaymentMethodEnum::InstaPay => new InstaPayGateway, // Add this
    };
    ```

## Unit Testing (Pest)

Run tests using `php artisan test`.
