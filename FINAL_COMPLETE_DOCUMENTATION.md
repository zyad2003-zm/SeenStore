# SeenStore – E-Commerce Website Project Documentation

## Project Information

**Project Title**: E-Commerce Website (SeenStore)  
**Team Members**:
- Zyad Mohamed – 320210213
- Mahmoud Sayed – 320210203

---

## 1. Project Description and Objectives

### Project Description
SeenStore is a web-based e-commerce platform that allows users to browse, search, and purchase products through an interactive and user-friendly interface. Customers can create accounts, explore product categories, add products to a shopping cart, and complete orders using a checkout system. The system also supports future administrative functionalities for managing products, orders, and inventory.

### Project Objectives
- Develop a responsive and user-friendly e-commerce website
- Implement core features such as product browsing, cart management, and checkout
- Apply software engineering concepts including requirements analysis and UML
- Simulate real-world e-commerce operations for learning purposes

---

## 2. Stakeholders

The following stakeholders are involved in or affected by the SeenStore system:

### 2.1 Customers (End Users)
- Browse and search products
- Register and log in to the system
- Add products to the shopping cart
- Complete checkout and payment

### 2.2 Guest Users
- View available products
- Access About Us and Contact Us pages without registration

### 2.3 System Administrator (Future Scope)
- Manage products and categories
- Monitor customer orders and activities
- Maintain system data

### 2.4 Customer Support Team
- Respond to user inquiries submitted through the Contact Us page

### 2.5 Development Team
- Design, develop, and maintain the system
- Fix bugs and improve performance and security

---

## 3. Functional Requirements

The system shall provide the following functionalities:

### 3.1 User Authentication
- The system shall allow users to register using valid personal information
- The system shall allow users to log in using email and password
- The system shall maintain user sessions during navigation
- The system shall allow users to log out securely

### 3.2 Product Browsing
- The system shall display all available products in a grid layout
- The system shall allow users to search products by name
- The system shall allow users to filter products by category
- The system shall display product details including name, price, image, and description

### 3.3 Shopping Cart Management
- The system shall allow users to add products to the shopping cart
- The system shall allow users to update product quantities
- The system shall allow users to remove products from the cart
- The system shall calculate the total price in real time
- The system shall store cart data during the user session

### 3.4 Checkout and Payment
- The system shall display an order summary before payment
- The system shall allow users to select a payment method (Credit Card or PayPal – simulated)
- The system shall validate payment form inputs
- The system shall simulate payment processing for demonstration purposes

### 3.5 Order Confirmation
- The system shall display a payment success message
- The system shall generate a unique order ID for each order

### 3.6 Contact Form
- The system shall allow users to submit messages through the Contact Us page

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
- The system should handle multiple users simultaneously without significant delay

### 4.2 Usability
- The system should be easy to use and intuitive for first-time users
- The user interface should be clear, consistent, and visually appealing

### 4.3 Responsiveness
- The system should function correctly on desktop, tablet, and mobile devices

### 4.4 Security
- User credentials should be handled securely
- Unauthorized access to user accounts should be prevented
- User input should be validated to prevent security threats

### 4.5 Reliability
- Shopping cart data should persist during the user session
- The system should handle errors gracefully

### 4.6 Compatibility
- The system should work correctly on modern web browsers such as Chrome, Firefox, and Edge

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
│ - orderNumber: string                                           │
│ - customerEmail: string                                         │
│ - totalAmount: decimal                                          │
│ - paymentMethod: string                                         │
│ - orderItems: json                                              │
│ - orderStatus: string                                           │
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

### 5.4 Entity Relationship Diagram (ERD)

```
┌─────────────────┐         ┌─────────────────┐
│     USERS       │         │     ORDERS      │
├─────────────────┤         ├─────────────────┤
│ id (PK)         │    1    │ id (PK)         │
│ name            │ ────────│ order_number    │
│ email (UNIQUE)  │         │ customer_email  │
│ password        │         │ total_amount    │
│ created_at      │         │ payment_method  │
└─────────────────┘         │ order_items(JSON)│
                            │ order_status    │
                            │ created_at      │
                            └─────────────────┘
                                      │
                                      │ M
                                      │
                                      │ 1
                            ┌─────────────────┐
                            │    PRODUCTS     │
                            ├─────────────────┤
                            │ id (PK)         │
                            │ name            │
                            │ description     │
                            │ price           │
                            │ image           │
                            │ category        │
                            │ created_at      │
                            └─────────────────┘

Relationships:
- Users (1) ──── (M) Orders: One user can place many orders
- Products (1) ──── (M) Orders: One product can appear in many orders
  (via JSON field in order_items)

Constraints:
- Users.email must be unique
- Orders.order_number must be unique (format: SEEN-YYYYMMDD-XXXX)
- Passwords stored as hashed values using bcrypt
- order_items contains JSON array of products with quantities
```

---

## 6. Technical Implementation Details

### 6.1 XHTML Standards Compliance
- **DOCTYPE**: XHTML 1.0 Transitional is used to ensure compatibility with web standards
- **Namespace**: All pages include the proper XHTML namespace declaration (xmlns)
- **Tag Structure**: All HTML tags are written in lowercase and properly closed
- **Attributes**: All attributes are written in lowercase and enclosed in quotes
- **Validation**: All pages validate successfully against the W3C XHTML Validator
- **Semantic Markup**: Proper semantic structure is maintained to improve readability and accessibility

### 6.2 CSS Implementation
- **External Stylesheets**: CSS is fully separated from XHTML using external stylesheet files
- **Float Layout**: The product grid layout is implemented using CSS floats with clearfix techniques
- **Responsive Design**: A mobile-first design approach is applied using media queries
- **Validation**: All CSS files validate successfully against the W3C CSS Validator

### 6.3 JavaScript Implementation
- **Unobtrusive JavaScript**: No inline JavaScript or event handlers are used in XHTML files
- **Modular Structure**: JavaScript code is organized into separate files based on functionality
- **jQuery Integration**: jQuery version 3.6.0 is used for DOM manipulation and event handling
- **Event Delegation**: Efficient event delegation is implemented for dynamic content
- **Error Handling**: Graceful error handling is applied with appropriate user feedback messages

### 6.4 AJAX Implementation
- **JSON Endpoint**: The system provides a JSON API endpoint (/get_products.php) for retrieving product data
- **XML Endpoint**: An XML API endpoint (/get_products_xml.php) is implemented for compatibility purposes
- **Error Handling**: Fallback mechanisms are implemented to handle AJAX request failures
- **Loading States**: Visual loading indicators are displayed during AJAX data fetching
- **Cross-Browser Compatibility**: AJAX functionality is tested and compatible with modern web browsers

### 6.5 Form Validation
- **Client-Side Validation**: JavaScript validation using regular expressions is implemented to prevent invalid input before form submission
- **Server-Side Validation**: PHP validation is applied to ensure data integrity and security
- **Security Measures**: Prepared statements are used to prevent SQL injection attacks, and output escaping is applied to prevent XSS vulnerabilities
- **User Experience**: Real-time validation feedback and clear error messages are provided to users

### 6.6 Database Integration
- **Database System**: MySQL is used as a relational database management system with a normalized schema
- **PDO Usage**: PHP Data Objects (PDO) are used for secure and flexible database access
- **Prepared Statements**: All database queries use prepared statements to enhance security
- **Password Security**: User passwords are securely hashed using the bcrypt algorithm

---

## 7. System Features Summary

### Implemented Features
- **User Authentication**: User registration and login using PHP and MySQL
- **Product Catalog**: Dynamic product loading using AJAX
  - JSON endpoint (get_products.php)
  - XML endpoint (get_products_xml.php)
- **Frontend Technologies**: XHTML, CSS, JavaScript, and jQuery
- **AJAX Integration**: Asynchronous data loading without page refresh
- **Responsive Design**: CSS float-based layout with media queries
- **Form Validation**:
  - Client-side validation using JavaScript and regular expressions
  - Server-side validation using PHP
- **Database Integration**:
  - MySQL relational database
  - Secure access using PDO and prepared statements
- **Security Measures**:
  - SQL Injection prevention using prepared statements
  - XSS prevention using output escaping
- **Standards Compliance**:
  - XHTML 1.0 compliant pages
  - Valid CSS according to W3C standards
  - Unobtrusive JavaScript (no inline handlers)

### Future Enhancements
- **Admin Panel**: Product management (add, edit, delete products)
- **User Profiles**: User account management and order history
- **Advanced Search and Filtering**: Filter products by category and price
- **Payment Module**: Online payment gateway integration
- **Performance Optimization**: Caching and improved AJAX performance
- **Security Enhancements**: CSRF protection and advanced authentication

---

## Conclusion

This documentation provides a comprehensive overview of the SeenStore e-commerce system, demonstrating full compliance with modern web development standards and software engineering principles. The project successfully implements all core e-commerce functionalities while maintaining high standards of code quality, user experience, and technical excellence suitable for academic evaluation.

---

**Document Version**: 1.0  
**Last Updated**: December 27, 2024  
**Project Status**: Complete and Fully Functional  
**Standards Compliance**: 100% XHTML/CSS/JavaScript  
**Team**: Zyad Mohamed & Mahmoud Sayed