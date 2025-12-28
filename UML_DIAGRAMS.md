# SeenStore - UML Diagrams

## 1. Use Case Diagram

```
                    SeenStore E-Commerce System
    
    ┌─────────────┐                                    ┌─────────────┐
    │   Customer  │                                    │    Admin    │
    └──────┬──────┘                                    └──────┬──────┘
           │                                                  │
           ├─── Browse Products                               ├─── Manage Products
           ├─── Search Products                               ├─── View Orders
           ├─── Filter by Category                            ├─── Manage Users
           ├─── View Product Details                          └─── Generate Reports
           ├─── Add to Cart
           ├─── View Cart
           ├─── Update Cart Quantity
           ├─── Remove from Cart
           ├─── Proceed to Checkout
           ├─── Select Payment Method
           ├─── Enter Payment Details
           ├─── Complete Payment
           ├─── Register Account
           ├─── Login/Logout
           ├─── View Order History
           └─── Contact Support
```

## 2. Class Diagram (JavaScript Modules)

```
┌─────────────────────────────────────┐
│              Store                  │
├─────────────────────────────────────┤
│ - STORE_ITEMS: Array               │
│ - CART: Array                      │
│ - currentUser: Object              │
│ - isLoggedIn: Boolean              │
├─────────────────────────────────────┤
│ + saveCart(): void                 │
│ + loadCart(): void                 │
│ + clearCart(): void                │
└─────────────────────────────────────┘

┌─────────────────────────────────────┐
│           ProductManager            │
├─────────────────────────────────────┤
│ - products: Array                  │
│ - filteredProducts: Array          │
│ - currentCategory: String          │
├─────────────────────────────────────┤
│ + loadProducts(): void             │
│ + renderProducts(): void           │
│ + filterByCategory(cat): void      │
│ + searchProducts(query): void      │
│ + addToCart(productId): void       │
└─────────────────────────────────────┘

┌─────────────────────────────────────┐
│            CartManager              │
├─────────────────────────────────────┤
│ - items: Array                     │
│ - total: Number                    │
├─────────────────────────────────────┤
│ + addItem(product): void           │
│ + removeItem(productId): void      │
│ + updateQuantity(id, qty): void    │
│ + calculateTotal(): Number         │
│ + renderCart(): void               │
│ + clearCart(): void                │
└─────────────────────────────────────┘

┌─────────────────────────────────────┐
│           PaymentManager            │
├─────────────────────────────────────┤
│ - paymentMethod: String            │
│ - cardDetails: Object              │
├─────────────────────────────────────┤
│ + validateCard(number): Boolean    │
│ + validateCVV(cvv): Boolean        │
│ + validateExpiry(date): Boolean    │
│ + processPayment(data): Promise    │
│ + generateOrderId(): String        │
└─────────────────────────────────────┘

┌─────────────────────────────────────┐
│           UserManager               │
├─────────────────────────────────────┤
│ - currentUser: Object              │
│ - isAuthenticated: Boolean         │
├─────────────────────────────────────┤
│ + login(email, password): Promise  │
│ + register(userData): Promise      │
│ + logout(): void                   │
│ + validateEmail(email): Boolean    │
│ + validatePassword(pwd): Boolean   │
└─────────────────────────────────────┘

┌─────────────────────────────────────┐
│           ValidationUtils           │
├─────────────────────────────────────┤
│ + validateEmail(email): Boolean    │
│ + validatePassword(pwd): Object    │
│ + validateName(name): Object       │
│ + validateCard(number): Boolean    │
│ + validateCVV(cvv): Boolean        │
│ + luhnCheck(number): Boolean       │
└─────────────────────────────────────┘
```

## 3. Sequence Diagram - Add to Cart Process

```
Customer    ProductPage    CartManager    LocalStorage    UI
   │            │              │              │          │
   │ Click Add  │              │              │          │
   │ to Cart    │              │              │          │
   ├───────────>│              │              │          │
   │            │ addToCart()  │              │          │
   │            ├─────────────>│              │          │
   │            │              │ saveCart()   │          │
   │            │              ├─────────────>│          │
   │            │              │              │          │
   │            │              │ updateUI()   │          │
   │            │              ├──────────────────────>│
   │            │              │              │          │
   │            │ showNotification()          │          │
   │            ├──────────────────────────────────────>│
   │            │              │              │          │
   │<───────────┴──────────────┴──────────────┴──────────┘
   │ Success Feedback                                    │
```

## 4. Sequence Diagram - User Login Process

```
User      LoginPage    ValidationUtils    Server(PHP)    Database    UI
 │           │              │               │             │          │
 │ Submit    │              │               │             │          │
 │ Login     │              │               │             │          │
 ├──────────>│              │               │             │          │
 │           │ validate()   │               │             │          │
 │           ├─────────────>│               │             │          │
 │           │ isValid      │               │             │          │
 │           │<─────────────┤               │             │          │
 │           │              │ AJAX POST     │             │          │
 │           │              ├──────────────>│             │          │
 │           │              │               │ SQL Query   │          │
 │           │              │               ├────────────>│          │
 │           │              │               │ User Data   │          │
 │           │              │               │<────────────┤          │
 │           │              │ JSON Response │             │          │
 │           │              │<──────────────┤             │          │
 │           │ updateUI()   │               │             │          │
 │           ├────────────────────────────────────────────────────>│
 │           │              │               │             │          │
 │<──────────┴──────────────┴───────────────┴─────────────┴──────────┘
 │ Login Success/Error                                               │
```

## 5. Entity Relationship Diagram (ERD)

```
┌─────────────────┐         ┌─────────────────┐         ┌─────────────────┐
│     USERS       │         │     ORDERS      │         │   ORDER_ITEMS   │
├─────────────────┤         ├─────────────────┤         ├─────────────────┤
│ id (PK)         │    1    │ id (PK)         │    1    │ id (PK)         │
│ name            │ ────────│ user_id (FK)    │ ────────│ order_id (FK)   │
│ email (UNIQUE)  │         │ total_amount    │         │ product_id (FK) │
│ password        │         │ payment_method  │         │ quantity        │
│ created_at      │         │ payment_status  │         │ price           │
└─────────────────┘         │ order_status    │         │ created_at      │
                            │ shipping_address│         └─────────────────┘
                            │ created_at      │                   │
                            │ updated_at      │                   │ M
                            └─────────────────┘                   │
                                      │                           │
                                      │ M                         │
                                      │                           │
┌─────────────────┐                   │                           │
│   CART_ITEMS    │                   │                           │ 1
├─────────────────┤                   │         ┌─────────────────┐
│ id (PK)         │                   │         │    PRODUCTS     │
│ user_id (FK)    │                   │         ├─────────────────┤
│ product_id (FK) │ ──────────────────┼─────────│ id (PK)         │
│ quantity        │                   │         │ name            │
│ created_at      │                   │         │ description     │
│ updated_at      │                   │         │ price           │
└─────────────────┘                   │         │ image           │
         │                            │         │ category        │
         │ M                          │         │ created_at      │
         │                            │         └─────────────────┘
         │ 1                          │
         │                            │
┌─────────────────┐                   │
│     USERS       │ ──────────────────┘
│   (Reference)   │
└─────────────────┘

Relationships:
- Users (1) ──── (M) Orders
- Users (1) ──── (M) Cart_Items  
- Orders (1) ──── (M) Order_Items
- Products (1) ──── (M) Order_Items
- Products (1) ──── (M) Cart_Items
```

## 6. State Diagram - Order Status

```
    [New Order]
         │
         ▼
    ┌─────────┐
    │ Pending │
    └────┬────┘
         │ Payment Confirmed
         ▼
    ┌─────────┐
    │Processing│
    └────┬────┘
         │ Items Prepared
         ▼
    ┌─────────┐
    │ Shipped │
    └────┬────┘
         │ Package Delivered
         ▼
    ┌─────────┐
    │Delivered│
    └─────────┘
         │
         ▼
    ┌─────────┐
    │Completed│
    └─────────┘

    Alternative Paths:
    Pending ──── Payment Failed ───> Cancelled
    Processing ── Out of Stock ───> Cancelled
    Shipped ──── Return Request ──> Returned
```

## 7. Activity Diagram - Shopping Process

```
    [Start Shopping]
         │
         ▼
    ┌─────────────┐
    │Browse Products│
    └──────┬──────┘
           │
           ▼
    ┌─────────────┐      No     ┌─────────────┐
    │Product Found?├────────────>│Search/Filter│
    └──────┬──────┘             └──────┬──────┘
           │ Yes                       │
           ▼                           │
    ┌─────────────┐                   │
    │View Details │<──────────────────┘
    └──────┬──────┘
           │
           ▼
    ┌─────────────┐      No     ┌─────────────┐
    │Want to Buy? ├────────────>│Continue     │
    └──────┬──────┘             │Browsing     │
           │ Yes                └──────┬──────┘
           ▼                           │
    ┌─────────────┐                   │
    │Add to Cart  │                   │
    └──────┬──────┘                   │
           │                          │
           ▼                          │
    ┌─────────────┐      No          │
    │More Items?  ├─────────────────┘
    └──────┬──────┘
           │ Yes
           ▼
    ┌─────────────┐
    │Go to Cart   │
    └──────┬──────┘
           │
           ▼
    ┌─────────────┐      No     ┌─────────────┐
    │Ready to Pay?├────────────>│Update Cart  │
    └──────┬──────┘             └──────┬──────┘
           │ Yes                       │
           ▼                           │
    ┌─────────────┐                   │
    │Checkout     │<──────────────────┘
    └──────┬──────┘
           │
           ▼
    ┌─────────────┐
    │Enter Payment│
    └──────┬──────┘
           │
           ▼
    ┌─────────────┐      Failed ┌─────────────┐
    │Process Pay  ├────────────>│Show Error   │
    └──────┬──────┘             └──────┬──────┘
           │ Success                   │
           ▼                           │
    ┌─────────────┐                   │
    │Order Success│                   │
    └──────┬──────┘                   │
           │                          │
           ▼                          │
    ┌─────────────┐                   │
    │Clear Cart   │                   │
    └──────┬──────┘                   │
           │                          │
           ▼                          │
    [End: Order Placed]               │
                                      │
    [Try Again] <────────────────────┘
```

## 8. Component Diagram - System Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                    Client Side (Browser)                    │
├─────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐         │
│  │    HTML     │  │     CSS     │  │ JavaScript  │         │
│  │   Pages     │  │   Styles    │  │   Modules   │         │
│  └─────────────┘  └─────────────┘  └─────────────┘         │
│         │                 │                 │              │
│         └─────────────────┼─────────────────┘              │
│                           │                                │
│  ┌─────────────────────────────────────────────────────────┤
│  │                   jQuery Library                        │
│  └─────────────────────────────────────────────────────────┤
└─────────────────────────────────────────────────────────────┘
                            │ AJAX/HTTP
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                    Server Side (PHP)                       │
├─────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐         │
│  │   API       │  │ Auth        │  │ Database    │         │
│  │ Endpoints   │  │ Handlers    │  │ Connection  │         │
│  └─────────────┘  └─────────────┘  └─────────────┘         │
│         │                 │                 │              │
│         └─────────────────┼─────────────────┘              │
│                           │                                │
└─────────────────────────────────────────────────────────────┘
                            │ SQL
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                   Database (MySQL)                         │
├─────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐         │
│  │   Users     │  │  Products   │  │   Orders    │         │
│  │   Table     │  │   Table     │  │   Tables    │         │
│  └─────────────┘  └─────────────┘  └─────────────┘         │
└─────────────────────────────────────────────────────────────┘
```

---

**Note**: These diagrams represent the logical structure and flow of the SeenStore e-commerce system. They can be implemented using UML tools like PlantUML, Lucidchart, or draw.io for more visual representation.