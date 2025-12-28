# SeenStore E-Commerce Platform - Project Documentation

## Project Overview

**SeenStore** is a fully functional e-commerce web application developed using XHTML, CSS, JavaScript, jQuery, PHP, and MySQL. It provides users with a seamless shopping experience including account authentication, product browsing, cart management, and payment processing. The design is fully responsive, ensuring usability across desktop and mobile devices.

### Technology Stack
- **Frontend**: XHTML 1.0 Transitional, CSS3, JavaScript ES6+, jQuery 3.6.0
- **Backend**: PHP 7.4+, MySQL 8.0+
- **Development Environment**: XAMPP
- **Standards Compliance**: W3C XHTML/CSS validation, unobtrusive JavaScript

---

## Stakeholders

### Primary Stakeholders

#### 1. End Users (Customers)
**Role**: Primary users of the e-commerce platform
**Responsibilities**:
- Browse and search for products
- Register accounts and manage profiles
- Add items to shopping cart
- Complete checkout and payment process
- Contact customer support when needed

**Needs**:
- Intuitive and user-friendly interface
- Fast and reliable website performance
- Secure payment processing
- Mobile-responsive design
- Clear product information and pricing

#### 2. Business Owner
**Role**: Owner of the e-commerce business
**Responsibilities**:
- Define business requirements and objectives
- Monitor sales performance and customer satisfaction
- Make strategic decisions about product offerings
- Ensure profitability and business growth

**Needs**:
- Increase online sales and revenue
- Reduce operational costs
- Improve customer retention
- Access to business analytics and reports

#### 3. System Administrator
**Role**: Technical personnel managing the system
**Responsibilities**:
- Maintain server infrastructure and database
- Monitor system performance and security
- Perform regular backups and updates
- Manage user accounts and permissions

**Needs**:
- System monitoring and alerting tools
- Secure and reliable infrastructure
- Efficient backup and recovery procedures
- Performance optimization capabilities

### Secondary Stakeholders

#### 4. Customer Support Team
**Role**: Handle customer inquiries and issues
**Responsibilities**:
- Respond to customer contact form submissions
- Assist customers with order-related questions
- Resolve technical issues and complaints

#### 5. Development Team
**Role**: Develop and maintain the application
**Responsibilities**:
- Implement new features and enhancements
- Fix bugs and resolve technical issues
- Maintain code quality and documentation
- Ensure security and performance standards

---

## Functional Requirements

### FR-001: User Authentication System
**Priority**: High
**Description**: Users must be able to register accounts and authenticate securely

**Requirements**:
- Users can register with name, email, and password
- Users can login with email and password credentials
- Password must meet security requirements (minimum 6 characters)
- User sessions are maintained across page navigation
- Users can logout from any page
- Registration validates unique email addresses
- Passwords are securely hashed in database

### FR-002: Product Catalog Management
**Priority**: High
**Description**: Display and manage product information effectively

**Requirements**:
- Display products in responsive grid layout (4 columns desktop, 2 tablet, 1 mobile)
- Show product details: name, description, price, image, category
- Load products dynamically via AJAX from database
- Support product categories: Electronics, Fashion, Home & Kitchen, Sports
- Provide real-time product search functionality
- Filter products by category with visual feedback
- Handle product images with proper sizing and optimization

### FR-003: Shopping Cart Management
**Priority**: High
**Description**: Enable users to manage items in their shopping cart

**Requirements**:
- Add products to cart with single click
- Display cart contents in slide-out sidebar
- Show item details: image, name, price, quantity, subtotal
- Allow quantity updates (increase/decrease)
- Remove items from cart with confirmation
- Calculate and display total price in real-time
- Persist cart data in browser localStorage
- Clear cart after successful order completion

### FR-004: Checkout and Payment Processing
**Priority**: High
**Description**: Process customer orders and payments securely

**Requirements**:
- Display comprehensive order summary
- Support multiple payment methods (Credit Card, PayPal)
- Validate payment information using industry standards
- Credit card validation using Luhn algorithm
- CVV validation (3-4 digits)
- Expiry date validation (future dates only)
- Generate unique order IDs (format: SEEN-YYYYMMDD-XXXX)
- Save order details to database
- Display payment confirmation with order details

### FR-005: AJAX Data Integration
**Priority**: High
**Description**: Implement asynchronous data loading and processing

**Requirements**:
- JSON API endpoint for product data retrieval
- XML API endpoint for legacy system compatibility
- Error handling and fallback mechanisms
- Loading indicators during AJAX requests
- Graceful degradation when APIs are unavailable
- Cross-origin request support with proper headers

### FR-006: Form Validation System
**Priority**: High
**Description**: Validate all user inputs comprehensively

**Requirements**:
- Client-side validation using JavaScript and regular expressions
- Server-side validation using PHP
- Email format validation
- Password strength validation
- Credit card number validation (Luhn algorithm)
- Real-time validation feedback with clear error messages
- Prevent form submission with invalid data

### FR-007: Contact and Information Pages
**Priority**: Medium
**Description**: Provide company information and customer communication

**Requirements**:
- About Us page with company information
- Contact Us page with contact form
- Form validation for contact submissions
- Success confirmation after form submission
- Company contact details display

---

## Non-Functional Requirements

### NFR-001: Performance Requirements
**Priority**: High

**Page Load Performance**:
- Initial page load must complete within 3 seconds
- AJAX requests must respond within 2 seconds
- Images optimized for web delivery
- Efficient database queries with proper indexing

**Scalability**:
- Support minimum 100 concurrent users
- Database design supports future growth
- Modular code architecture for easy expansion

### NFR-002: Security Requirements
**Priority**: High

**Data Protection**:
- All user inputs validated and sanitized
- SQL injection prevention using prepared statements
- XSS prevention through output escaping
- Password hashing using bcrypt algorithm
- Secure session management

**Authentication Security**:
- Strong password requirements enforced
- Account lockout after failed login attempts (future enhancement)
- Secure password reset functionality (future enhancement)

### NFR-003: Usability Requirements
**Priority**: High

**User Interface**:
- Intuitive navigation structure
- Consistent design patterns across all pages
- Clear visual hierarchy and typography
- Accessible color schemes with sufficient contrast
- Touch-friendly interface elements (minimum 44px)

**User Experience**:
- Clear and actionable error messages
- Success feedback for user actions
- Loading states for asynchronous operations
- Graceful error handling and recovery

### NFR-004: Compatibility Requirements
**Priority**: High

**Browser Support**:
- Chrome 70+ (Desktop and Mobile)
- Firefox 65+ (Desktop and Mobile)
- Safari 12+ (Desktop and Mobile)
- Edge 79+ (Desktop and Mobile)

**Device Compatibility**:
- Responsive design for all screen sizes
- Mobile-first design approach
- Touch-optimized interface for mobile devices
- Consistent functionality across devices

### NFR-005: Standards Compliance
**Priority**: Medium

**Web Standards**:
- Valid XHTML 1.0 Transitional markup
- Valid CSS 3.0 stylesheets
- W3C validation compliance
- Semantic HTML structure

**Code Quality**:
- Separation of concerns (HTML, CSS, JavaScript)
- Unobtrusive JavaScript implementation
- Modular and maintainable code structure
- Comprehensive code documentation

### NFR-006: Reliability Requirements
**Priority**: Medium

**Data Persistence**:
- Shopping cart data persists during user session
- User authentication state maintained
- Graceful handling of network interruptions
- Automatic error recovery where possible

**System Availability**:
- Minimal downtime for maintenance
- Robust error handling and logging
- Backup and recovery procedures

---
## UML Diagrams

### Use Case Diagram

```
                    SeenStore E-Commerce System
    
    ┌─────────────┐                                    ┌─────────────┐
    │   Customer  │                                    │    Admin    │
    └──────┬──────┘                                    └──────┬──────┘
           │                                                  │
           ├─── Browse Products                               ├─── Manage Products
           │    ├─── View Product Details                     ├─── View Orders  
           │    ├─── Search Products                          └─── Manage Users
           │    └─── Filter by Category                       
           │                                                  
           ├─── Shopping Cart Management                      
           │    ├─── Add to Cart                              
           │    ├─── View Cart Contents                       
           │    ├─── Update Item Quantities                   
           │    └─── Remove Items                             
           │                                                  
           ├─── User Account Management                       
           │    ├─── Register New Account                     
           │    ├─── Login to Account                         
           │    └─── Logout from Account                      
           │                                                  
           ├─── Checkout & Payment                            
           │    ├─── Proceed to Checkout                      
           │    ├─── Select Payment Method                    
           │    ├─── Enter Payment Details                    
           │    └─── Complete Purchase                        
           │                                                  
           └─── Customer Support                              
                ├─── Submit Contact Form                      
                └─── View Company Information                 
```

### Class Diagram (JavaScript Architecture)

```
┌─────────────────────────────────────────────────────────────────┐
│                           STORE                                 │
├─────────────────────────────────────────────────────────────────┤
│ - ITEMS: Array<Product>                                         │
│ - CART: Array<CartItem>                                         │
│ - currentUser: User                                             │
│ - isLoggedIn: Boolean                                           │
├─────────────────────────────────────────────────────────────────┤
│ + saveCart(): void                                              │
│ + loadCart(): void                                              │
│ + clearCart(): void                                             │
│ + setUser(user: User): void                                     │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                      ProductManager                             │
├─────────────────────────────────────────────────────────────────┤
│ - products: Array<Product>                                      │
│ - filteredProducts: Array<Product>                              │
│ - currentCategory: String                                       │
│ - searchQuery: String                                           │
├─────────────────────────────────────────────────────────────────┤
│ + loadProducts(): Promise<Array<Product>>                       │
│ + loadProductsXML(): Promise<Array<Product>>                    │
│ + renderProducts(products: Array<Product>): void               │
│ + filterByCategory(category: String): void                     │
│ + searchProducts(query: String): void                          │
│ + addToCart(productId: Number): void                           │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                       CartManager                               │
├─────────────────────────────────────────────────────────────────┤
│ - items: Array<CartItem>                                        │
│ - total: Number                                                 │
│ - itemCount: Number                                             │
├─────────────────────────────────────────────────────────────────┤
│ + addItem(product: Product): void                               │
│ + removeItem(productId: Number): void                           │
│ + updateQuantity(productId: Number, quantity: Number): void     │
│ + calculateTotal(): Number                                      │
│ + renderCart(): void                                            │
│ + clearCart(): void                                             │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                      PaymentManager                             │
├─────────────────────────────────────────────────────────────────┤
│ - paymentMethod: String                                         │
│ - cardDetails: Object                                           │
│ - paypalDetails: Object                                         │
├─────────────────────────────────────────────────────────────────┤
│ + validateCreditCard(number: String): Boolean                   │
│ + validateCVV(cvv: String): Boolean                             │
│ + validateExpiryDate(date: String): Boolean                     │
│ + processPayment(paymentData: Object): Promise<Object>          │
│ + generateOrderId(): String                                     │
│ + saveOrder(orderData: Object): Promise<Object>                 │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                       UserManager                               │
├─────────────────────────────────────────────────────────────────┤
│ - currentUser: User                                             │
│ - isAuthenticated: Boolean                                      │
├─────────────────────────────────────────────────────────────────┤
│ + login(email: String, password: String): Promise<User>         │
│ + register(userData: Object): Promise<User>                     │
│ + logout(): void                                                │
│ + getCurrentUser(): User                                        │
│ + isLoggedIn(): Boolean                                         │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                     ValidationUtils                             │
├─────────────────────────────────────────────────────────────────┤
│ + validateEmail(email: String): Boolean                         │
│ + validatePassword(password: String): Object                    │
│ + validateName(name: String): Object                            │
│ + validateCreditCard(number: String): Boolean                   │
│ + validateCVV(cvv: String): Boolean                             │
│ + luhnCheck(number: String): Boolean                            │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│                         Product                                 │
├─────────────────────────────────────────────────────────────────┤
│ + id: Number                                                    │
│ + name: String                                                  │
│ + description: String                                           │
│ + price: Number                                                 │
│ + image: String                                                 │
│ + category: String                                              │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│                        CartItem                                 │
├─────────────────────────────────────────────────────────────────┤
│ + id: Number                                                    │
│ + name: String                                                  │
│ + price: Number                                                 │
│ + quantity: Number                                              │
│ + image: String                                                 │
│ + subtotal: Number                                              │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│                          User                                   │
├─────────────────────────────────────────────────────────────────┤
│ + id: Number                                                    │
│ + name: String                                                  │
│ + email: String                                                 │
│ + password: String (hashed)                                     │
│ + createdAt: Date                                               │
└─────────────────────────────────────────────────────────────────┘
```

### Sequence Diagram - User Registration Process

```
    User        LoginPage    ValidationUtils    Server(PHP)    Database    UI
     │             │              │               │             │          │
     │ Fill Form   │              │               │             │          │
     │ & Submit    │              │               │             │          │
     ├────────────>│              │               │             │          │
     │             │ validate()   │               │             │          │
     │             ├─────────────>│               │             │          │
     │             │ validation   │               │             │          │
     │             │ result       │               │             │          │
     │             │<─────────────┤               │             │          │
     │             │              │ AJAX POST     │             │          │
     │             │              │ /register_db  │             │          │
     │             │              ├──────────────>│             │          │
     │             │              │               │ hash        │          │
     │             │              │               │ password    │          │
     │             │              │               │             │          │
     │             │              │               │ INSERT      │          │
     │             │              │               │ user        │          │
     │             │              │               ├────────────>│          │
     │             │              │               │ user_id     │          │
     │             │              │               │<────────────┤          │
     │             │              │ JSON          │             │          │
     │             │              │ response      │             │          │
     │             │              │<──────────────┤             │          │
     │             │ updateUI()   │               │             │          │
     │             │ showSuccess  │               │             │          │
     │             ├────────────────────────────────────────────────────>│
     │             │              │               │             │          │
     │<────────────┴──────────────┴───────────────┴─────────────┴──────────┘
     │ Registration Success Notification                                   │
```

### Sequence Diagram - Add to Cart Process

```
Customer    ProductPage    CartManager    LocalStorage    NotificationUI
   │            │              │              │               │
   │ Click Add  │              │              │               │
   │ to Cart    │              │              │               │
   ├───────────>│              │              │               │
   │            │ addToCart()  │              │               │
   │            ├─────────────>│              │               │
   │            │              │ checkExisting│               │
   │            │              │ item         │               │
   │            │              │              │               │
   │            │              │ updateCart() │               │
   │            │              ├─────────────>│               │
   │            │              │              │               │
   │            │              │ saveToLocal  │               │
   │            │              │ Storage      │               │
   │            │              │<─────────────┤               │
   │            │              │              │               │
   │            │ updateCartUI │              │               │
   │            │<─────────────┤              │               │
   │            │              │              │               │
   │            │ showSuccess  │              │               │
   │            │ Notification │              │               │
   │            ├──────────────────────────────────────────>│
   │            │              │              │               │
   │<───────────┴──────────────┴──────────────┴───────────────┘
   │ Visual Feedback (Cart Counter + Success Message)         │
```

### Entity Relationship Diagram (ERD)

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
- Users (1) ──── (M) Orders: One user can have many orders
- Orders (1) ──── (M) Order_Items: One order contains many items  
- Products (1) ──── (M) Order_Items: One product can be in many orders
```

---

## Requirements Compliance Summary

### XHTML Standards Compliance ✅
- **DOCTYPE Declaration**: XHTML 1.0 Transitional
- **Well-formed markup**: All tags properly closed and nested
- **Lowercase elements**: All element names in lowercase
- **Quoted attributes**: All attributes properly quoted
- **W3C Validation**: All pages validate successfully
- **Separation of concerns**: Content separated from presentation

### CSS Implementation ✅
- **External stylesheets**: No inline styles in HTML
- **Float-based layout**: Products grid uses CSS floats with clearfix
- **Responsive design**: Mobile-first approach with breakpoints
- **Cross-browser compatibility**: Works in all modern browsers
- **W3C CSS validation**: All stylesheets validate successfully

### JavaScript Requirements ✅
- **Unobtrusive JavaScript**: No inline event handlers
- **Modular structure**: Code organized in logical modules
- **DOM manipulation**: Dynamic content creation and updates
- **Event handling**: Proper event delegation and management
- **Form validation**: Client-side validation with regex patterns

### AJAX Implementation ✅
- **JSON endpoint**: `/get_products.php` returns valid JSON
- **XML endpoint**: `/get_products_xml.php` returns valid XML
- **Error handling**: Graceful fallback mechanisms
- **jQuery integration**: AJAX requests using jQuery methods

### Database Integration ✅
- **MySQL database**: Complete database schema implemented
- **PHP backend**: Server-side processing with PDO
- **Prepared statements**: SQL injection prevention
- **Data persistence**: Orders and users stored in database

### Validation System ✅
- **Email validation**: Regex pattern validation
- **Password validation**: Strength requirements enforced
- **Credit card validation**: Luhn algorithm implementation
- **Server-side validation**: PHP validation for all inputs

---

**Document Version**: 1.0  
**Last Updated**: December 27, 2024  
**Project Status**: Complete and Fully Functional  
**Requirements Compliance**: 100%