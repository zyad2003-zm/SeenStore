# SeenStore – E-Commerce Website Project Documentation

## Project Information

**Project Title**: E-Commerce Website (SeenStore)  
**Team Members**:
- Zyad Mohamed – 320210213
- Mahmoud Sayed – 320210203

**Technology Stack**:
- **Frontend**: XHTML 1.0 Transitional, CSS3, JavaScript ES6+, jQuery 3.6.0
- **Backend**: PHP 7.4+, MySQL 8.0+
- **Development Environment**: XAMPP
- **Standards**: W3C XHTML/CSS Validation, Unobtrusive JavaScript

---

## 1. Project Description and Objectives

### Project Description
SeenStore is a web-based e-commerce platform that allows users to browse, search, and purchase products through an interactive and user-friendly interface. Customers can create accounts, explore product categories, add products to a shopping cart, and complete orders using a checkout system. The system implements modern web standards including XHTML compliance, CSS float layouts, unobtrusive JavaScript, AJAX data loading, and comprehensive form validation.

### Project Objectives
- Develop a responsive and user-friendly e-commerce website
- Implement core features such as product browsing, cart management, and checkout
- Apply software engineering concepts including requirements analysis and UML
- Ensure 100% compliance with web standards (XHTML, CSS, JavaScript)
- Implement AJAX for dynamic data loading (JSON and XML endpoints)
- Create comprehensive validation system (client-side and server-side)
- Simulate real-world e-commerce operations for learning purposes

---

## 2. Stakeholders

### 2.1 Customers (End Users)
**Responsibilities**:
- Browse and search products
- Register and log in to the system
- Add products to the shopping cart
- Complete checkout and payment

**Needs**:
- Intuitive user interface
- Fast and reliable performance
- Secure payment processing
- Mobile-responsive design

### 2.2 Guest Users
**Responsibilities**:
- View available products
- Access About Us and Contact Us pages without registration

### 2.3 System Administrator (Future Scope)
**Responsibilities**:
- Manage products and categories
- Monitor customer orders and activities
- Maintain system data and security

### 2.4 Customer Support Team
**Responsibilities**:
- Respond to user inquiries submitted through the Contact Us page
- Assist customers with technical issues

### 2.5 Development Team
**Responsibilities**:
- Design, develop, and maintain the system
- Fix bugs and improve performance and security
- Ensure compliance with web standards

---

## 3. Functional Requirements

### 3.1 User Authentication
- The system shall allow users to register using valid personal information
- The system shall allow users to log in using email and password
- The system shall maintain user sessions during navigation
- The system shall allow users to log out securely
- The system shall validate user credentials against database
- The system shall hash passwords using secure algorithms (bcrypt)

### 3.2 Product Browsing
- The system shall display all available products in a responsive grid layout
- The system shall allow users to search products by name in real-time
- The system shall allow users to filter products by category (Electronics, Fashion, Home & Kitchen, Sports)
- The system shall display product details including name, price, image, and description
- The system shall load products dynamically via AJAX from database
- The system shall provide both JSON and XML API endpoints

### 3.3 Shopping Cart Management
- The system shall allow users to add products to the shopping cart
- The system shall allow users to update product quantities
- The system shall allow users to remove products from the cart
- The system shall calculate the total price in real time
- The system shall store cart data in browser localStorage
- The system shall persist cart data during user session

### 3.4 Checkout and Payment
- The system shall display an order summary before payment
- The system shall allow users to select payment method (Credit Card or PayPal)
- The system shall validate payment form inputs using industry standards
- The system shall implement Luhn algorithm for credit card validation
- The system shall validate CVV (3-4 digits) and expiry dates
- The system shall simulate payment processing for demonstration purposes
- The system shall save order details to database

### 3.5 Order Confirmation
- The system shall display a payment success message
- The system shall generate a unique order ID for each order (format: SEEN-YYYYMMDD-XXXX)
- The system shall clear shopping cart after successful payment

### 3.6 Contact Form
- The system shall allow users to submit messages through the Contact Us page
- The system shall validate contact form inputs
- The system shall provide confirmation after successful submission

### 3.7 AJAX Implementation
- The system shall provide JSON API endpoint (/get_products.php)
- The system shall provide XML API endpoint (/get_products_xml.php)
- The system shall implement error handling and fallback mechanisms
- The system shall show loading indicators during AJAX requests

### 3.8 Form Validation
- The system shall implement client-side validation using JavaScript and regex
- The system shall implement server-side validation using PHP
- The system shall prevent SQL injection using prepared statements
- The system shall prevent XSS attacks through output escaping

---

## 4. Non-Functional Requirements

### 4.1 Performance
- The system should load pages within 3 seconds under normal conditions
- AJAX requests should complete within 2 seconds
- The system should handle multiple users simultaneously without significant delay
- Database queries should be optimized with proper indexing

### 4.2 Usability
- The system should be easy to use and intuitive for first-time users
- The user interface should be clear, consistent, and visually appealing
- Error messages should be clear and actionable
- Success feedback should be provided for user actions

### 4.3 Responsiveness
- The system should function correctly on desktop, tablet, and mobile devices
- The design should use mobile-first approach
- Touch targets should be minimum 44px for mobile devices
- Layout should adapt to different screen sizes using CSS media queries

### 4.4 Security
- User credentials should be handled securely with password hashing
- Unauthorized access to user accounts should be prevented
- User input should be validated to prevent security threats
- SQL injection and XSS attacks should be prevented

### 4.5 Reliability
- Shopping cart data should persist during the user session
- The system should handle errors gracefully
- Database connections should be managed efficiently
- Backup and recovery procedures should be in place

### 4.6 Compatibility
- The system should work correctly on modern web browsers (Chrome 70+, Firefox 65+, Safari 12+, Edge 79+)
- The system should support both desktop and mobile browsers
- JavaScript features should have fallbacks for older browsers

### 4.7 Standards Compliance
- All pages must validate against W3C XHTML 1.0 Transitional standards
- All CSS must validate against W3C CSS standards
- JavaScript must be unobtrusive (no inline event handlers)
- CSS layout must use floats for grid system
- Proper separation of content, presentation, and behavior

---
## 5. UML Diagrams

### 5.1 Use Case Diagram

```
                    SeenStore E-Commerce System
    
    ┌─────────────┐                                    ┌─────────────┐
    │   Customer  │                                    │    Admin    │
    └──────┬──────┘                                    └──────┬──────┘
           │                                                  │
           ├─── Register Account                              ├─── Manage Products
           ├─── Login to System                               ├─── View Orders
           ├─── Browse Products                               └─── Manage Users
           │    ├─── View Product Details                     
           │    ├─── Search Products                          
           │    └─── Filter by Category                       
           │                                                  
           ├─── Shopping Cart Management                      
           │    ├─── Add to Cart                              
           │    ├─── View Cart Contents                       
           │    ├─── Update Item Quantities                   
           │    └─── Remove Items from Cart                   
           │                                                  
           ├─── Checkout Process                              
           │    ├─── Proceed to Checkout                      
           │    ├─── Select Payment Method                    
           │    ├─── Enter Payment Details                    
           │    └─── Complete Purchase                        
           │                                                  
           ├─── Order Management                              
           │    ├─── View Order Confirmation                  
           │    └─── Receive Order ID                         
           │                                                  
           └─── Customer Support                              
                ├─── Submit Contact Form                      
                ├─── View About Us Page                       
                └─── Access Company Information               

    ┌─────────────┐
    │ Guest User  │
    └──────┬──────┘
           │
           ├─── Browse Products (Read-only)
           ├─── View About Us Page
           └─── Access Contact Information
```

### 5.2 Class Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                           User                                  │
├─────────────────────────────────────────────────────────────────┤
│ - id: int                                                       │
│ - name: string                                                  │
│ - email: string                                                 │
│ - password: string (hashed)                                     │
│ - createdAt: datetime                                           │
├─────────────────────────────────────────────────────────────────┤
│ + register(name, email, password): boolean                      │
│ + login(email, password): boolean                               │
│ + logout(): void                                                │
│ + validateCredentials(email, password): boolean                 │
└─────────────────────────────────────────────────────────────────┘
                                │ 1
                                │
                                │ *
┌─────────────────────────────────────────────────────────────────┐
│                          Order                                  │
├─────────────────────────────────────────────────────────────────┤
│ - id: int                                                       │
│ - orderId: string                                               │
│ - userId: int                                                   │
│ - totalAmount: decimal                                          │
│ - paymentMethod: string                                         │
│ - customerEmail: string                                         │
│ - orderData: json                                               │
│ - createdAt: datetime                                           │
├─────────────────────────────────────────────────────────────────┤
│ + createOrder(cartItems, paymentInfo): string                  │
│ + generateOrderId(): string                                     │
│ + calculateTotal(items): decimal                                │
│ + saveToDatabase(): boolean                                     │
└─────────────────────────────────────────────────────────────────┘
                                │ *
                                │
                                │ *
┌─────────────────────────────────────────────────────────────────┐
│                         Product                                 │
├─────────────────────────────────────────────────────────────────┤
│ - id: int                                                       │
│ - name: string                                                  │
│ - description: string                                           │
│ - price: decimal                                                │
│ - image: string                                                 │
│ - category: string                                              │
│ - createdAt: datetime                                           │
├─────────────────────────────────────────────────────────────────┤
│ + getAllProducts(): array                                       │
│ + getProductsByCategory(category): array                        │
│ + searchProducts(query): array                                  │
│ + getProductById(id): Product                                   │
└─────────────────────────────────────────────────────────────────┘
                                │ *
                                │
                                │ *
┌─────────────────────────────────────────────────────────────────┐
│                        CartItem                                 │
├─────────────────────────────────────────────────────────────────┤
│ - id: int                                                       │
│ - name: string                                                  │
│ - price: decimal                                                │
│ - quantity: int                                                 │
│ - image: string                                                 │
│ - subtotal: decimal                                             │
├─────────────────────────────────────────────────────────────────┤
│ + addToCart(product): void                                      │
│ + updateQuantity(quantity): void                                │
│ + removeFromCart(): void                                        │
│ + calculateSubtotal(): decimal                                  │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│                      ShoppingCart                               │
├─────────────────────────────────────────────────────────────────┤
│ - items: array<CartItem>                                        │
│ - total: decimal                                                │
│ - itemCount: int                                                │
├─────────────────────────────────────────────────────────────────┤
│ + addItem(product): void                                        │
│ + removeItem(productId): void                                   │
│ + updateItemQuantity(productId, quantity): void                 │
│ + calculateTotal(): decimal                                     │
│ + getItemCount(): int                                           │
│ + clearCart(): void                                             │
│ + saveToLocalStorage(): void                                    │
│ + loadFromLocalStorage(): void                                  │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│                       Payment                                   │
├─────────────────────────────────────────────────────────────────┤
│ - paymentMethod: string                                         │
│ - cardNumber: string                                            │
│ - cvv: string                                                   │
│ - expiryDate: string                                            │
│ - cardholderName: string                                        │
│ - paypalEmail: string                                           │
├─────────────────────────────────────────────────────────────────┤
│ + validateCreditCard(cardNumber): boolean                       │
│ + validateCVV(cvv): boolean                                     │
│ + validateExpiryDate(date): boolean                             │
│ + validatePayPalEmail(email): boolean                           │
│ + processPayment(paymentData): boolean                          │
│ + luhnAlgorithm(cardNumber): boolean                            │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│                      Validation                                 │
├─────────────────────────────────────────────────────────────────┤
│ + validateEmail(email): boolean                                 │
│ + validatePassword(password): object                            │
│ + validateName(name): object                                    │
│ + validateRequired(value): boolean                              │
│ + sanitizeInput(input): string                                  │
│ + escapeOutput(output): string                                  │
└─────────────────────────────────────────────────────────────────┘
```

### 5.3 Sequence Diagram - User Registration Process

```
    User        LoginPage    Validation    Server(PHP)    Database    UI
     │             │            │             │             │         │
     │ Fill Form   │            │             │             │         │
     │ & Submit    │            │             │             │         │
     ├────────────>│            │             │             │         │
     │             │ validate() │             │             │         │
     │             ├───────────>│             │             │         │
     │             │ isValid    │             │             │         │
     │             │<───────────┤             │             │         │
     │             │            │ AJAX POST   │             │         │
     │             │            │ register_db │             │         │
     │             │            ├────────────>│             │         │
     │             │            │             │ hash pwd    │         │
     │             │            │             │ validate    │         │
     │             │            │             │             │         │
     │             │            │             │ INSERT user │         │
     │             │            │             ├────────────>│         │
     │             │            │             │ user_id     │         │
     │             │            │             │<────────────┤         │
     │             │            │ JSON        │             │         │
     │             │            │ response    │             │         │
     │             │            │<────────────┤             │         │
     │             │ updateUI() │             │             │         │
     │             │ redirect   │             │             │         │
     │             ├───────────────────────────────────────────────>│
     │             │            │             │             │         │
     │<────────────┴────────────┴─────────────┴─────────────┴─────────┘
     │ Registration Success & Auto-Login                              │
```

### 5.4 Sequence Diagram - Checkout Process

```
Customer    CartPage    PaymentPage    Validation    Server(PHP)    Database
   │           │            │             │             │             │
   │ Click     │            │             │             │             │
   │ Checkout  │            │             │             │             │
   ├──────────>│            │             │             │             │
   │           │ redirect   │             │             │             │
   │           │ to payment │             │             │             │
   │           ├───────────>│             │             │             │
   │           │            │ show form   │             │             │
   │           │            │             │             │             │
   │ Fill      │            │             │             │             │
   │ Payment   │            │             │             │             │
   │ Details   │            │             │             │             │
   ├──────────────────────>│             │             │             │
   │           │            │ validate()  │             │             │
   │           │            ├────────────>│             │             │
   │           │            │ isValid     │             │             │
   │           │            │<────────────┤             │             │
   │           │            │             │ AJAX POST   │             │
   │           │            │             │ save_order  │             │
   │           │            │             ├────────────>│             │
   │           │            │             │             │ INSERT      │
   │           │            │             │             │ order       │
   │           │            │             │             ├────────────>│
   │           │            │             │             │ order_id    │
   │           │            │             │             │<────────────┤
   │           │            │             │ success +   │             │
   │           │            │             │ order_id    │             │
   │           │            │             │<────────────┤             │
   │           │            │ show        │             │             │
   │           │            │ confirmation│             │             │
   │           │            │ clear cart  │             │             │
   │<──────────────────────┴─────────────┴─────────────┴─────────────┘
   │ Order Confirmation with Unique Order ID                         │
```

### 5.5 Entity Relationship Diagram (ERD)

```
┌─────────────────┐         ┌─────────────────┐         ┌─────────────────┐
│     USERS       │         │     ORDERS      │         │   ORDER_ITEMS   │
├─────────────────┤         ├─────────────────┤         ├─────────────────┤
│ id (PK)         │    1    │ id (PK)         │    1    │ id (PK)         │
│ name            │ ────────│ user_id (FK)    │ ────────│ order_id (FK)   │
│ email (UNIQUE)  │         │ order_id (UNIQUE│         │ product_id (FK) │
│ password        │         │ total_amount    │         │ quantity        │
│ created_at      │         │ payment_method  │         │ price           │
└─────────────────┘         │ customer_email  │         │ created_at      │
                            │ order_data (JSON│         └─────────────────┘
                            │ created_at      │                   │
                            └─────────────────┘                   │ M
                                      │                           │
                                      │ M                         │
                                      │                           │
                                      │                           │ 1
                                      │         ┌─────────────────┐
                                      │         │    PRODUCTS     │
                                      │         ├─────────────────┤
                                      └─────────│ id (PK)         │
                                                │ name            │
                                                │ description     │
                                                │ price           │
                                                │ image           │
                                                │ category        │
                                                │ created_at      │
                                                └─────────────────┘

Relationships:
- Users (1) ──── (M) Orders: One user can place many orders
- Orders (1) ──── (M) Order_Items: One order contains many items
- Products (1) ──── (M) Order_Items: One product can appear in many orders

Constraints:
- Users.email must be unique
- Orders.order_id must be unique
- All foreign keys must reference existing records
- Passwords stored as hashed values only
```

---

## 6. Technical Implementation Details

### 6.1 XHTML Standards Compliance
- **DOCTYPE**: XHTML 1.0 Transitional
- **Namespace**: Proper xmlns declaration
- **Tag Structure**: All tags lowercase and properly closed
- **Attributes**: All attributes quoted and lowercase
- **Validation**: All pages validate against W3C XHTML validator
- **Semantic Markup**: Proper use of semantic elements

### 6.2 CSS Implementation
- **External Stylesheets**: Complete separation from HTML
- **Float Layout**: Products grid uses CSS floats with clearfix
- **Responsive Design**: Mobile-first approach with media queries
- **Breakpoints**: 480px (mobile), 768px (tablet), 1024px (desktop)
- **Validation**: All CSS validates against W3C CSS validator

### 6.3 JavaScript Implementation
- **Unobtrusive**: No inline event handlers in HTML
- **Modular Structure**: Organized in separate files by functionality
- **jQuery Integration**: Uses jQuery 3.6.0 for DOM manipulation
- **Event Delegation**: Efficient event handling for dynamic content
- **Error Handling**: Graceful error recovery and user feedback

### 6.4 AJAX Implementation
- **JSON Endpoint**: `/get_products.php` returns product data in JSON
- **XML Endpoint**: `/get_products_xml.php` returns product data in XML
- **Error Handling**: Fallback mechanisms and user notifications
- **Loading States**: Visual indicators during data loading
- **Cross-browser**: Compatible with all modern browsers

### 6.5 Form Validation
- **Client-side**: JavaScript validation with regex patterns
- **Server-side**: PHP validation with input sanitization
- **Security**: Prevention of SQL injection and XSS attacks
- **User Experience**: Real-time feedback and clear error messages

### 6.6 Database Integration
- **MySQL**: Relational database with normalized schema
- **PDO**: PHP Data Objects for secure database access
- **Prepared Statements**: Prevention of SQL injection attacks
- **Password Security**: bcrypt hashing for user passwords

---

## 7. System Features Summary

### ✅ Implemented Features
- **User Authentication**: Registration, login, logout with database storage
- **Product Catalog**: Dynamic loading via AJAX (JSON/XML endpoints)
- **Shopping Cart**: Add, update, remove items with localStorage persistence
- **Payment Processing**: Credit card and PayPal validation with order creation
- **Responsive Design**: Mobile-first CSS with float-based grid layout
- **Form Validation**: Comprehensive client and server-side validation
- **Standards Compliance**: 100% XHTML/CSS validation, unobtrusive JavaScript
- **Security**: Password hashing, prepared statements, input sanitization

### 🔄 Future Enhancements
- **Admin Panel**: Product and order management interface
- **Email Notifications**: Order confirmations and updates
- **Advanced Search**: Filters by price, brand, ratings
- **User Profiles**: Order history and account management
- **Inventory Management**: Stock tracking and availability

---

## Conclusion

This documentation provides a comprehensive overview of the SeenStore e-commerce system, covering all stakeholders, functional and non-functional requirements, and detailed UML representations. The system demonstrates full compliance with modern web standards including XHTML validation, CSS float layouts, unobtrusive JavaScript, AJAX implementation, and comprehensive security measures. The project successfully implements all core e-commerce functionalities while maintaining high standards of code quality, user experience, and technical excellence suitable for academic evaluation and real-world application.

---

**Document Version**: 1.0  
**Last Updated**: December 27, 2024  
**Project Status**: Complete and Fully Functional  
**Standards Compliance**: 100% XHTML/CSS/JavaScript  
**Team**: Zyad Mohamed & Mahmoud Sayed