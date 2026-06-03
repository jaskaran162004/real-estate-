# KolkataCommercials Backend API Documentation

Welcome to the API specification for **KolkataCommercials** commercial property portal. All requests/responses communicate in the JSON format. 

---

## 1. Authentication Endpoints

### 1.1 User Registration
* **Endpoint**: `POST /api/auth/register`
* **Headers**: `Content-Type: application/json`
* **Request Payload**:
```json
{
  "name": "Amit Chatterjee",
  "email": "amit@company.com",
  "phone": "9876543210",
  "password": "SecurePassword123"
}
```
* **Success Response (201 Created)**:
```json
{
  "success": true,
  "message": "Registration successful. Please check your email for the OTP verification code."
}
```

### 1.2 Verify Email OTP
* **Endpoint**: `POST /api/auth/verify-email`
* **Request Payload**:
```json
{
  "email": "amit@company.com",
  "otp": "548962"
}
```
* **Success Response (200 OK)**:
```json
{
  "success": true,
  "message": "Email verified successfully. Account is now active. Please log in."
}
```

### 1.3 Login / Obtain JWT Token
* **Endpoint**: `POST /api/auth/login`
* **Request Payload**:
```json
{
  "email": "amit@company.com",
  "password": "SecurePassword123"
}
```
* **Success Response (200 OK)**:
```json
{
  "success": true,
  "message": "Login successful.",
  "data": {
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "user": {
      "id": 1,
      "name": "Amit Chatterjee",
      "email": "amit@company.com",
      "phone": "9876543210"
    }
  }
}
```

### 1.4 Logout
* **Endpoint**: `POST /api/auth/logout`
* **Headers**: `Authorization: Bearer <JWT_TOKEN>`
* **Success Response (200 OK)**:
```json
{
  "success": true,
  "message": "Logged out successfully."
}
```

### 1.5 Forgot Password Request
* **Endpoint**: `POST /api/auth/forgot-password`
* **Request Payload**:
```json
{
  "email": "amit@company.com"
}
```
* **Success Response (200 OK)**:
```json
{
  "success": true,
  "message": "If the email is registered, a password reset link has been dispatched."
}
```

### 1.6 Reset Password Token Match
* **Endpoint**: `POST /api/auth/reset-password`
* **Request Payload**:
```json
{
  "token": "4693a7de1c49fd53b2f8a92...",
  "new_password": "NewSecretPassword123"
}
```
* **Success Response (200 OK)**:
```json
{
  "success": true,
  "message": "Password has been reset successfully. Please login with your new credentials."
}
```

---

## 2. Property Management

### 2.1 Search / Filter Listings
* **Endpoint**: `GET /api/properties/search`
* **Query Parameters**:
  * `city` (string)
  * `property_type` (Office, Shop, Warehouse, Commercial Land, Building)
  * `budget_min` (numeric)
  * `budget_max` (numeric)
  * `keywords` (string)
  * `page` (int, default: 1)
  * `limit` (int, default: 10)
  * `sort_by` (created_at, price, views_count, area)
  * `sort_order` (ASC, DESC)
* **Success Response (200 OK)**:
```json
{
  "success": true,
  "message": "Search completed.",
  "data": {
    "properties": [
      {
        "id": 1,
        "title": "Premium Office Sector V",
        "description": "5000 sqft plug-and-play office space...",
        "property_type": "Office",
        "price": "250000.00",
        "area": 5000,
        "city": "Kolkata",
        "state": "West Bengal",
        "full_address": "Sector V, Salt Lake City",
        "pincode": "700091",
        "status": "approved",
        "views_count": 12,
        "thumbnail": "uploads/properties/prop_1_abc123.jpg"
      }
    ],
    "pagination": {
      "total_items": 1,
      "current_page": 1,
      "limit": 10,
      "total_pages": 1
    }
  }
}
```

### 2.2 Create Property Listing
* **Endpoint**: `POST /api/properties`
* **Headers**: `Authorization: Bearer <JWT_TOKEN>` (Multipart Form Data supported for images)
* **Request Fields**:
  * `title` (string)
  * `description` (string)
  * `property_type` (Office, Shop, Warehouse, Commercial Land, Building)
  * `price` (decimal)
  * `area` (int)
  * `full_address` (string)
  * `pincode` (string)
  * `images[]` (file upload array, optional)
* **Success Response (201 Created)**:
```json
{
  "success": true,
  "message": "Property listing created successfully. Pending administrative verification.",
  "data": {
    "id": 2
  }
}
```

### 2.3 Edit Property Listing
* **Endpoint**: `PUT /api/properties/<id>`
* **Headers**: `Authorization: Bearer <JWT_TOKEN>`

---

## 3. Wishlist / Favorites

### 3.1 Retrieve Favorites
* **Endpoint**: `GET /api/favorites`
* **Headers**: `Authorization: Bearer <JWT_TOKEN>`

### 3.2 Add to Favorites
* **Endpoint**: `POST /api/favorites`
* **Headers**: `Authorization: Bearer <JWT_TOKEN>`
* **Request Payload**:
```json
{
  "property_id": 1
}
```

---

## 4. Leads / Contact Form

### 4.1 Submit Lead Inquiry
* **Endpoint**: `POST /api/leads`
* **Request Payload**:
```json
{
  "name": "Siddharth Sen",
  "email": "siddharth@gmail.com",
  "phone": "9830098300",
  "message": "Hi, I am interested in leasing this warehouse space. Please contact me.",
  "property_id": 1
}
```
* **Success Response (201 Created)**:
```json
{
  "success": true,
  "message": "Inquiry lead submitted successfully. The property owner has been notified."
}
```

---

## 5. Admin Console Endpoints

### 5.1 Admin Authentication
* **Endpoint**: `POST /api/admin/login`
* **Request Payload**:
```json
{
  "email": "admin@kolkatacommercials.com",
  "password": "Admin@Kolkata2026"
}
```

### 5.2 Approve Property Listing
* **Endpoint**: `PUT /api/admin/properties/<id>/approve`
* **Headers**: `Authorization: Bearer <ADMIN_JWT_TOKEN>`
