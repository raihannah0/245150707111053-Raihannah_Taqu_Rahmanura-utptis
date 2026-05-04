# API Dokumentasi - Product Management

## Base URL
http://127.0.0.1:8000/api

## Endpoints

### 1. GET /products
Menampilkan semua produk.

**Response 200 OK**
```json
[
    {"id": 1, "name": "Blush On", "price": 150000, "stock": 10},
    {"id": 2, "name": "Mascara", "price": 70000, "stock": 50},
    {"id": 3, "name": "Eyeshadow", "price": 67000, "stock": 30}
]