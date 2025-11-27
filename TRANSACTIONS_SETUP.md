# Electricity Transactions Database Setup

## Overview

I've added database storage for all electricity transactions. Previously, transactions were only sent to external APIs but never saved locally. Now all transactions are tracked in the database.

## What Was Added

### 1. Database Migration
- **File**: `database/migrations/2024_01_01_100000_create_electricity_transactions_table.php`
- **Table**: `electricity_transactions`
- **Fields**:
  - `id` - Primary key
  - `transaction_id` - Unique transaction ID from request
  - `user_id` - User who made the transaction (nullable, foreign key)
  - `meter_number` - Customer meter number
  - `amount` - Transaction amount
  - `status` - Transaction status (pending, success, failed)
  - `receipt_number` - Receipt number from provider
  - `token_code` - Electricity token code
  - `units` - Units purchased
  - `customer_name` - Customer name
  - `customer_account` - Customer account number
  - `response_data` - Full API response (JSON)
  - `request_data` - Full request data (JSON)
  - `external_reference` - Reference from external API
  - `provider` - Provider used (prepaidplus, prepaidplus-test, etc.)
  - `error_message` - Error message if failed
  - `processed_at` - When transaction was processed
  - `created_at`, `updated_at` - Timestamps

### 2. Model
- **File**: `app/Models/ElectricityTransaction.php`
- Includes relationships, scopes, and casts

### 3. Updated Controllers
- **ElectricityController**: Now saves transactions in `prepaidplusconfirmelectricity()` method
- **ElectricityBkController**: Now saves transactions in `prepaidplusconfirmelectricityTest()` method

### 4. New Transaction Controller
- **File**: `app/Http/Controllers/TransactionController.php`
- Endpoints to retrieve and query transactions

## Setup Instructions

### Step 1: Run Migration
```bash
php artisan migrate
```

This will create the `electricity_transactions` table in your database.

### Step 2: Verify Table Creation
```sql
SHOW TABLES;
-- Should now show: electricity_transactions

DESCRIBE electricity_transactions;
-- Should show all the fields listed above
```

## New API Endpoints

### GET `/api/transactions`
Get all transactions (paginated, filtered by authenticated user)

**Query Parameters:**
- `status` - Filter by status (pending, success, failed)
- `meter_number` - Filter by meter number
- `from_date` - Filter from date (YYYY-MM-DD)
- `to_date` - Filter to date (YYYY-MM-DD)
- `per_page` - Results per page (default: 15)

**Example:**
```
GET /api/transactions?status=success&per_page=20
```

**Response:**
```json
{
  "result": "SUCCESS",
  "message": null,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "transaction_id": "TXN123456789",
        "user_id": 1,
        "meter_number": "12345678901",
        "amount": "50.00",
        "status": "success",
        "receipt_number": "REC123456",
        "token_code": "token_code_here",
        "units": 100,
        "customer_name": "John Doe",
        "provider": "prepaidplus",
        "created_at": "2024-01-01T12:00:00.000000Z"
      }
    ],
    "total": 10,
    "per_page": 15
  }
}
```

### GET `/api/transactions/{id}`
Get a specific transaction by ID

**Example:**
```
GET /api/transactions/1
```

### GET `/api/transactions/transaction-id/{transactionId}`
Get transaction by transaction ID (the transID from the request)

**Example:**
```
GET /api/transactions/transaction-id/TXN123456789
```

### GET `/api/transactions/statistics`
Get transaction statistics

**Response:**
```json
{
  "result": "SUCCESS",
  "message": null,
  "data": {
    "total_transactions": 100,
    "successful_transactions": 95,
    "failed_transactions": 3,
    "pending_transactions": 2,
    "total_amount": "5000.00",
    "total_units": 10000
  }
}
```

## How Transactions Are Saved

### Purchase Flow:
1. **Transaction Created**: When a purchase request is made, a transaction record is created with status `pending`
2. **API Call**: The external API is called
3. **Transaction Updated**: 
   - If successful: Status updated to `success` with all receipt details
   - If failed: Status updated to `failed` with error message

### Endpoints That Save Transactions:
- `POST /api/electricity/purchase` → Saves via `prepaidplusconfirmelectricity()`
- `POST /api/electricity/purchase-production` → Saves via `prepaidplusconfirmelectricityTest()`
- `POST /api/buyelectricity` → Saves via `prepaidplusconfirmelectricity()`
- `POST /api/buyelectricityprod` → Saves via `prepaidplusconfirmelectricityTest()`

## Testing

1. **Make a purchase**:
   ```bash
   POST /api/electricity/purchase
   {
     "transID": "TXN123456789",
     "meterNumber": "12345678901",
     "amount": 50.00,
     "elec_token": "token_from_verify"
   }
   ```

2. **Check the database**:
   ```sql
   SELECT * FROM electricity_transactions ORDER BY created_at DESC LIMIT 1;
   ```

3. **Query via API**:
   ```bash
   GET /api/transactions/transaction-id/TXN123456789
   ```

## Benefits

1. **Transaction History**: All transactions are now stored locally
2. **Audit Trail**: Complete record of all requests and responses
3. **Error Tracking**: Failed transactions are logged with error messages
4. **Reporting**: Can generate reports and statistics
5. **Debugging**: Full request/response data stored for troubleshooting
6. **User History**: Users can see their transaction history

## Notes

- Transactions are automatically linked to authenticated users (if available)
- All request and response data is stored as JSON for full audit trail
- Failed transactions are still saved for tracking purposes
- The `transaction_id` field is unique to prevent duplicates

