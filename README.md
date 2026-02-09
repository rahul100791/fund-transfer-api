# Fund Transfer API (Symfony + MySQL + Redis)

## Overview

This project implements a **secure and reliable fund transfer API** designed to demonstrate production-ready backend engineering practices for financial systems.

The focus is on:

- Transaction integrity
- Concurrency safety
- Reliability under load
- Clean architecture and testing

This is **not a full payment system**, but a robust core component that could exist inside one.

---

## Tech Stack

| Layer           | Technology                  |
| --------------- | --------------------------- |
| Language        | PHP 8.3                     |
| Framework       | Symfony                     |
| Database        | MySQL (Doctrine ORM)        |
| Cache / Locking | Redis                       |
| Testing         | PHPUnit (Symfony Test Pack) |
| Logging         | Monolog                     |

---

## Features

### Core Functionality

- Create accounts with balances
- Transfer funds between accounts via API
- Audit trail for all transfers
- Input validation and error handling
- Integration test coverage

### Reliability & Safety Mechanisms

#### 1. Atomic Database Transactions

Transfers run inside a DB transaction to guarantee **ACID properties**.

#### 2. Row-Level Locking

Accounts are locked using **SELECT FOR UPDATE** to prevent concurrent modifications.

#### 3. Distributed Redis Lock

Prevents concurrent transfers across multiple app instances.

#### 4. Idempotency Keys

Prevents duplicate transfers caused by retries or network failures.

#### 5. Precise Money Calculations

Money uses **decimal + BCMath**, never floating-point.

#### 6. Logging & Monitoring

Failed transfers are logged for audit and debugging.

---

## Architecture

The application follows a clean layered structure:

```
Controller → DTO → Service → Entity → Database
```

### Layers Explained

| Layer      | Responsibility       |
| ---------- | -------------------- |
| Controller | HTTP + JSON handling |
| DTO        | Request validation   |
| Service    | Business logic       |
| Entity     | Database models      |
| Repository | Persistence          |

The **TransferService** encapsulates the core business logic.

---

## Database Schema

### Account

Stores wallet balances.

| Field      | Type            |
| ---------- | --------------- |
| id         | int             |
| email      | string (unique) |
| balance    | decimal(15,2)   |
| created_at | datetime        |

### Transfer

Audit trail for money movement.

| Field           | Type     |
| --------------- | -------- |
| id              | int      |
| from_account_id | int      |
| to_account_id   | int      |
| amount          | decimal  |
| status          | string   |
| created_at      | datetime |

### IdempotencyKey

Stores processed requests.

| Field      | Type            |
| ---------- | --------------- |
| key        | string (unique) |
| response   | text            |
| created_at | datetime        |

---

## Transfer Flow

1. Validate request
2. Check Idempotency key
3. Acquire Redis distributed lock
4. Start DB transaction
5. Lock account rows (pessimistic write)
6. Verify balance
7. Debit sender & credit receiver
8. Save transfer record
9. Commit transaction
10. Store idempotent response
11. Release lock

This ensures **no double spending**.

---

## API Endpoints

### Transfer Funds

**POST /api/transfers**

Headers:

```
Content-Type: application/json
Idempotency-Key: unique-request-id
```

Body:

```json
{
    "fromAccount": 1,
    "toAccount": 2,
    "amount": "100.00"
}
```

Response:

```json
{
    "status": "success"
}
```

---

## Local Setup

### 1. Install Dependencies

```
composer install
```

### 2. Configure Environment

Update `.env`:

```
DATABASE_URL="mysql://root:@127.0.0.1:3306/fund_api"
REDIS_URL=redis://127.0.0.1:6379
```

### 3. Create Database

```
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

### 4. Start Redis

```
redis-server
```

### 5. Run Symfony Server

```
symfony server:start
```

---

## Running Tests

```
php bin/phpunit
```

Tests include:

- Successful transfer
- Validation failure
- API response checks

---

## Security Considerations

- No floating point arithmetic
- Transaction rollback on failure
- Distributed locking
- Idempotent endpoints
- Input validation via DTOs
- Error logging

---

## Future Improvements

If this were extended into a production system:

- Authentication & authorization (JWT)
- Rate limiting
- Async processing via queues
- Account creation API
- Pagination & reporting endpoints
- Monitoring dashboards
- Docker deployment
- CI/CD pipeline

---

## Summary

This project demonstrates how to build **reliable financial APIs** using modern PHP and Symfony practices, with strong focus on:

- Correctness
- Safety
- Scalability
- Production readiness
