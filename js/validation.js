// ========================
//      Validation Utilities
// ========================

/**
 * Email validation using regex
 * @param {string} email - Email address to validate
 * @returns {boolean} - True if valid, false otherwise
 */
function validateEmail(email) {
  const emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
  return emailRegex.test(email);
}

/**
 * Password validation using regex
 * @param {string} password - Password to validate
 * @returns {object} - {valid: boolean, message: string}
 */
function validatePassword(password) {
  if (password.length < 6) {
    return { valid: false, message: "Password must be at least 6 characters long" };
  }
  if (password.length > 50) {
    return { valid: false, message: "Password must be less than 50 characters" };
  }
  // At least one letter and one number
  const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d).+$/;
  if (!passwordRegex.test(password)) {
    return { valid: false, message: "Password must contain at least one letter and one number" };
  }
  return { valid: true, message: "" };
}

/**
 * Credit Card validation using Luhn Algorithm
 * @param {string} number - Card number to validate
 * @returns {boolean} - True if valid, false otherwise
 */
function validateCreditCard(number) {
  // Remove all non-digit characters
  const digits = number.replace(/\D/g, '');
  
  // Check if empty or too short
  if (digits.length < 13 || digits.length > 19) {
    return false;
  }
  
  // Luhn Algorithm implementation
  let sum = 0;
  let isEven = false;
  
  // Loop through digits from right to left
  for (let i = digits.length - 1; i >= 0; i--) {
    let digit = parseInt(digits[i]);
    
    if (isEven) {
      digit *= 2;
      if (digit > 9) {
        digit -= 9;
      }
    }
    
    sum += digit;
    isEven = !isEven;
  }
  
  return sum % 10 === 0;
}

/**
 * CVV validation using regex
 * @param {string} cvv - CVV to validate
 * @returns {boolean} - True if valid, false otherwise
 */
function validateCVV(cvv) {
  const cvvRegex = /^\d{3,4}$/;
  return cvvRegex.test(cvv);
}

/**
 * Expiry date validation
 * @param {string} expiryDate - Date in YYYY-MM format
 * @returns {object} - {valid: boolean, message: string}
 */
function validateExpiryDate(expiryDate) {
  if (!expiryDate) {
    return { valid: false, message: "Expiry date is required" };
  }
  
  const today = new Date();
  const currentYear = today.getFullYear();
  const currentMonth = today.getMonth() + 1; // getMonth() returns 0-11
  
  const [year, month] = expiryDate.split('-').map(Number);
  
  if (year < currentYear || (year === currentYear && month < currentMonth)) {
    return { valid: false, message: "Card has expired" };
  }
  
  if (year > currentYear + 20) {
    return { valid: false, message: "Invalid expiry date" };
  }
  
  return { valid: true, message: "" };
}

/**
 * Phone number validation using regex
 * @param {string} phone - Phone number to validate
 * @returns {object} - {valid: boolean, message: string}
 */
function validatePhone(phone) {
  if (!phone || phone.trim().length === 0) {
    return { valid: false, message: "Phone number is required" };
  }
  
  // Remove all non-digit characters for validation
  const digits = phone.replace(/\D/g, '');
  
  if (digits.length < 10 || digits.length > 15) {
    return { valid: false, message: "Phone number must be between 10-15 digits" };
  }
  
  // International phone regex (supports +, spaces, hyphens, parentheses)
  const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
  if (!phoneRegex.test(digits)) {
    return { valid: false, message: "Invalid phone number format" };
  }
  
  return { valid: true, message: "" };
}

/**
 * Comprehensive form validation
 * @param {object} formData - Form data to validate
 * @returns {object} - {valid: boolean, errors: array}
 */
function validateForm(formData) {
  const errors = [];
  
  // Validate each field based on type
  Object.keys(formData).forEach(field => {
    const value = formData[field];
    
    switch (field) {
      case 'email':
        if (!validateEmail(value)) {
          errors.push({ field, message: "Invalid email format" });
        }
        break;
        
      case 'password':
        const passwordValidation = validatePassword(value);
        if (!passwordValidation.valid) {
          errors.push({ field, message: passwordValidation.message });
        }
        break;
        
      case 'name':
      case 'firstName':
      case 'lastName':
        const nameValidation = validateName(value);
        if (!nameValidation.valid) {
          errors.push({ field, message: nameValidation.message });
        }
        break;
        
      case 'phone':
        const phoneValidation = validatePhone(value);
        if (!phoneValidation.valid) {
          errors.push({ field, message: phoneValidation.message });
        }
        break;
        
      case 'cardNumber':
        if (!validateCreditCard(value)) {
          errors.push({ field, message: "Invalid credit card number" });
        }
        break;
        
      case 'cvv':
        if (!validateCVV(value)) {
          errors.push({ field, message: "Invalid CVV (3-4 digits required)" });
        }
        break;
        
      case 'expiryDate':
        const expiryValidation = validateExpiryDate(value);
        if (!expiryValidation.valid) {
          errors.push({ field, message: expiryValidation.message });
        }
        break;
    }
  });
  
  return {
    valid: errors.length === 0,
    errors: errors
  };
}

/**
 * Real-time validation for input fields
 * @param {string} fieldId - ID of the field to validate
 * @param {string} value - Value to validate
 * @param {string} type - Type of validation to perform
 */
function validateField(fieldId, value, type) {
  const field = $(fieldId);
  const errorContainer = field.parent().find('.error-message');
  
  let isValid = true;
  let message = '';
  
  switch (type) {
    case 'email':
      isValid = validateEmail(value);
      message = isValid ? '' : 'Invalid email format';
      break;
      
    case 'password':
      const result = validatePassword(value);
      isValid = result.valid;
      message = result.message;
      break;
      
    case 'name':
      const nameResult = validateName(value);
      isValid = nameResult.valid;
      message = nameResult.message;
      break;
      
    case 'card':
      isValid = validateCreditCard(value);
      message = isValid ? '' : 'Invalid credit card number';
      break;
      
    case 'cvv':
      isValid = validateCVV(value);
      message = isValid ? '' : 'Invalid CVV';
      break;
  }
  
  // Update UI
  if (isValid) {
    field.parent().removeClass('error');
    errorContainer.remove();
  } else {
    field.parent().addClass('error');
    if (errorContainer.length === 0) {
      field.parent().append(`<div class="error-message">${message}</div>`);
    } else {
      errorContainer.text(message);
    }
  }
  
  return isValid;
}

/**
 * Name validation using regex
 * @param {string} name - Name to validate
 * @returns {object} - {valid: boolean, message: string}
 */
function validateName(name) {
  if (!name || name.trim().length < 2) {
    return { valid: false, message: "Name must be at least 2 characters long" };
  }
  if (name.trim().length > 50) {
    return { valid: false, message: "Name must be less than 50 characters" };
  }
  // Only letters, spaces, hyphens, and apostrophes
  const nameRegex = /^[a-zA-Z\s'-]+$/;
  if (!nameRegex.test(name.trim())) {
    return { valid: false, message: "Name can only contain letters, spaces, hyphens, and apostrophes" };
  }
  
  return { valid: true, message: "" };
}

/**
 * Card number validation using regex
 * @param {string} cardNumber - Card number to validate (with or without spaces)
 * @returns {object} - {valid: boolean, message: string}
 */
function validateCardNumber(cardNumber) {
  // Remove spaces
  const cleaned = cardNumber.replace(/\s/g, '');
  
  // Check if it's all digits
  const digitsOnly = /^\d+$/;
  if (!digitsOnly.test(cleaned)) {
    return { valid: false, message: "Card number must contain only digits" };
  }
  
  // Check length (13-19 digits for most cards)
  if (cleaned.length < 13 || cleaned.length > 19) {
    return { valid: false, message: "Card number must be between 13 and 19 digits" };
  }
  
  // Luhn algorithm validation
  if (!luhnCheck(cleaned)) {
    return { valid: false, message: "Invalid card number (failed checksum)" };
  }
  
  return { valid: true, message: "" };
}

/**
 * Luhn algorithm for card number validation
 * @param {string} cardNumber - Card number without spaces
 * @returns {boolean} - True if valid
 */
function luhnCheck(cardNumber) {
  let sum = 0;
  let isEven = false;
  
  for (let i = cardNumber.length - 1; i >= 0; i--) {
    let digit = parseInt(cardNumber[i]);
    
    if (isEven) {
      digit *= 2;
      if (digit > 9) {
        digit -= 9;
      }
    }
    
    sum += digit;
    isEven = !isEven;
  }
  
  return sum % 10 === 0;
}

/**
 * CVV validation using regex
 * @param {string} cvv - CVV to validate
 * @returns {object} - {valid: boolean, message: string}
 */
function validateCVVDetailed(cvv) {
  const cvvRegex = /^\d{3,4}$/;
  if (!cvvRegex.test(cvv)) {
    return { valid: false, message: "CVV must be 3 or 4 digits" };
  }
  return { valid: true, message: "" };
}

/**
 * Expiry date validation
 * @param {string} expiryDate - Date in YYYY-MM format
 * @returns {object} - {valid: boolean, message: string}
 */
function validateExpiryDateDetailed(expiryDate) {
  if (!expiryDate) {
    return { valid: false, message: "Expiry date is required" };
  }
  
  const [year, month] = expiryDate.split('-');
  const expiry = new Date(parseInt(year), parseInt(month) - 1);
  const now = new Date();
  const currentMonth = new Date(now.getFullYear(), now.getMonth());
  
  if (expiry < currentMonth) {
    return { valid: false, message: "Card has expired" };
  }
  
  return { valid: true, message: "" };
}

/**
 * Display validation error message
 * @param {string|HTMLElement|jQuery} element - Form element selector, element, or jQuery object
 * @param {string} message - Error message
 */
function showValidationError(element, message) {
  let $element;
  if (typeof element === 'string') {
    $element = $(element);
  } else if (element && element.jquery) {
    // It's already a jQuery object
    $element = element;
  } else {
    $element = $(element);
  }
  
  if (!$element.length) {
    console.warn('Element not found for validation error:', element);
    return;
  }
  
  // Remove existing error
  const existingError = $element.siblings('.error-message');
  if (existingError.length) {
    existingError.remove();
  }
  
  // Add error class
  $element.addClass('error');
  
  // Add error message
  const errorDiv = $('<div class="error-message"></div>').text(message);
  $element.after(errorDiv);
}

/**
 * Clear validation error
 * @param {string|HTMLElement|jQuery} element - Form element selector, element, or jQuery object
 */
function clearValidationError(element) {
  let $element;
  if (typeof element === 'string') {
    $element = $(element);
  } else if (element && element.jquery) {
    // It's already a jQuery object
    $element = element;
  } else {
    $element = $(element);
  }
  
  if ($element.length) {
    $element.removeClass('error');
    $element.siblings('.error-message').remove();
  }
}

/**
 * Validate login form
 * @param {string} email - Email address
 * @param {string} password - Password
 * @returns {object} - {valid: boolean, errors: array}
 */
function validateLoginForm(email, password) {
  const errors = [];
  
  if (!email || !validateEmail(email)) {
    errors.push({ field: 'login-email', message: 'Please enter a valid email address' });
  }
  
  if (!password || password.length < 6) {
    errors.push({ field: 'login-password', message: 'Password must be at least 6 characters' });
  }
  
  return {
    valid: errors.length === 0,
    errors: errors
  };
}

/**
 * Validate registration form
 * @param {object} formData - Form data object
 * @returns {object} - {valid: boolean, errors: array}
 */
function validateRegisterForm(formData) {
  const errors = [];
  
  // Validate name
  const nameValidation = validateName(formData.name);
  if (!nameValidation.valid) {
    errors.push({ field: 'register-name', message: nameValidation.message });
  }
  
  // Validate email
  if (!formData.email || !validateEmail(formData.email)) {
    errors.push({ field: 'register-email', message: 'Please enter a valid email address' });
  }
  
  // Validate password
  const passwordValidation = validatePassword(formData.password);
  if (!passwordValidation.valid) {
    errors.push({ field: 'register-password', message: passwordValidation.message });
  }
  
  // Validate confirm password
  if (formData.password !== formData.confirmPassword) {
    errors.push({ field: 'confirm-password', message: 'Passwords do not match' });
  }
  
  return {
    valid: errors.length === 0,
    errors: errors
  };
}

/**
 * Validate payment form
 * @param {object} formData - Form data object
 * @returns {object} - {valid: boolean, errors: array}
 */
function validatePaymentForm(formData) {
  const errors = [];
  
  if (formData.paymentMethod === 'credit-card') {
    // Validate card number
    if (!formData.cardNumber || formData.cardNumber.trim() === '') {
      errors.push({ field: 'card-number', message: 'Card number is required' });
    } else {
      const cardValidation = validateCardNumber(formData.cardNumber);
      if (!cardValidation.valid) {
        errors.push({ field: 'card-number', message: cardValidation.message });
      }
    }
    
    // Validate CVV
    if (!formData.cvv || formData.cvv.trim() === '') {
      errors.push({ field: 'cvv', message: 'CVV is required' });
    } else {
      const cvvValidation = validateCVV(formData.cvv);
      if (!cvvValidation.valid) {
        errors.push({ field: 'cvv', message: cvvValidation.message });
      }
    }
    
    // Validate expiry date
    if (!formData.expiryDate || formData.expiryDate.trim() === '') {
      errors.push({ field: 'expiry-date', message: 'Expiry date is required' });
    } else {
      const expiryValidation = validateExpiryDate(formData.expiryDate);
      if (!expiryValidation.valid) {
        errors.push({ field: 'expiry-date', message: expiryValidation.message });
      }
    }
    
    // Validate card holder name
    if (!formData.cardName || formData.cardName.trim() === '') {
      errors.push({ field: 'card-name', message: 'Card holder name is required' });
    } else {
      const nameValidation = validateName(formData.cardName);
      if (!nameValidation.valid) {
        errors.push({ field: 'card-name', message: 'Please enter a valid card holder name' });
      }
    }
  } else if (formData.paymentMethod === 'paypal') {
    // Validate PayPal email
    if (!formData.paypalEmail || formData.paypalEmail.trim() === '') {
      errors.push({ field: 'paypal-email', message: 'PayPal email is required' });
    } else if (!validateEmail(formData.paypalEmail)) {
      errors.push({ field: 'paypal-email', message: 'Please enter a valid PayPal email address' });
    }
  }
  
  return {
    valid: errors.length === 0,
    errors: errors
  };
}

