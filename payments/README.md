# Payment Gateway Module

A Laravel-based backend module that provides a unified API for working with multiple payment providers (PayGateA,
PayGateB).

## Requirements

- Docker
- Laravel Sail

## Setup

1. Clone the repository and navigate to the project directory.

2. Install dependencies:

```bash
   composer install
```

3. Copy the environment file:

```bash
   cp .env.example .env
```

4. Start the containers:

```bash
   ./vendor/bin/sail up -d
```

5. Generate the application key:

```bash
   ./vendor/bin/sail artisan key:generate
```

6. Run the migrations and seeders:

```bash
   ./vendor/bin/sail artisan migrate --seed
```

## API

### Create Payment

`POST /api/payments`

**Request body:**

```json
{
    "provider": "paygate_a",
    "amount": "100.00",
    "currency": "USD",
    "order_id": 1, //take from db after running seeders
    "description": "Test payment"
}
```

Supported providers: `paygate_a`, `paygate_b`.

**Response:**

```json
{
    "id": 1,
    "provider": "paygate_a",
    "external_id": "a-12345",
    "status": "pending",
    "payment_url": "https://paygate-a.test/external/payment/a-12345"
}
```

---

### Handle Callback

`POST /api/callbacks/{provider}`

Where `{provider}` is `paygate_a` or `paygate_b`.

**PayGateA payload:**

```json
{
    "payment_id": "a-12345",
    "merchant_order_id": "1",
    "status": "paid"
}
```

**PayGateB payload:**

```json
{
    "id": "b-12345",
    "order": "1",
    "state": "success"
}
```

**Response:**

```json
{
    "id": 1,
    "status": "success"
}
```

---

### Internal Status Map

| PayGateA | PayGateB | Internal |
|----------|----------|----------|
| new      | created  | pending  |
| paid     | success  | success  |
| rejected | error    | failed   |

## Testing with Postman

Import `brazy-test.postman_collection.json` from the repository root.

The collection uses two variables:

- `base_url` — set to `http://localhost` by default
- `external_id` — copy the `external_id` from the create payment response and set it before sending a callback request

## Architecture

```text
app/
├── Http/
│   ├── Controllers/        # PaymentController, CallbackController
│   └── Requests/           # CreatePaymentRequest, CallbackRequest
├── Interfaces/             # PaymentProvider interface
├── Services/               # PaymentService, PaymentProviderResolver
├── Helpers/                # ProviderHelper
├── PaymentProviders/
│   ├── DTOs/               # CreatePaymentDTO, PaymentResponseDTO, CallbackDTO
│   ├── Mappers/            # Mapper, PayGateAMapper, PayGateBMapper
│   └── Providers/          # PayGateA, PayGateB
└── Models/                 # Payment, Order
```

### Adding a New Provider

1. Create a mapper implementing `Mapper` in `app/PaymentProviders/Mappers/`
2. Create a provider implementing `PaymentProvider` in `app/PaymentProviders/Providers/`
3. Add the provider to `app/Enums/Provider.php`
4. Register the provider in `AppServiceProvider`:
```php
   Provider::C->value => new PayGateC(
        new PayGateCMapper(),
        new Client(['base_uri' => $config[Provider::C->value]['base_url']]),
   ),
```
5. Add `paygate_c` to `config/payments.php` providers list
