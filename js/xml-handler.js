// ========================
//      XML AJAX Handler
// ========================

/**
 * Load products from XML endpoint
 * @param {function} callback - Callback function to handle products
 */
function loadProductsXML(callback) {
  $.ajax({
    url: 'get_products_xml.php',
    type: 'GET',
    dataType: 'xml',
    success: function(xml) {
      const products = [];
      
      // Parse XML
      $(xml).find('product').each(function() {
        const product = {
          id: parseInt($(this).find('id').text()),
          name: $(this).find('name').text(),
          description: $(this).find('description').text(),
          price: parseFloat($(this).find('price').text()),
          image: $(this).find('image').text(),
          category: $(this).find('category').text()
        };
        products.push(product);
      });
      
      if (typeof callback === 'function') {
        callback(products);
      }
    },
    error: function(xhr, status, error) {
      console.error("Error loading XML products:", error);
      
      // Fallback to JSON - call callback with empty array to trigger JSON load
      if (typeof callback === 'function') {
        callback([]);
      } else {
        // If no callback, try JSON directly
        $.ajax({
          url: 'get_products.php',
          type: 'GET',
          dataType: 'json',
          success: function(data) {
            console.log("Products fetched from JSON (fallback):", data);
            if (typeof window.STORE_ITEMS !== 'undefined') {
              window.STORE_ITEMS = data;
            }
            if (typeof window.renderProducts === 'function') {
              window.renderProducts();
            }
          },
          error: function() {
            notify("Failed to load products. Please check your connection.", "error");
          }
        });
      }
    }
  });
}

/**
 * Convert products array to XML format
 * @param {array} products - Array of product objects
 * @returns {string} - XML string
 */
function productsToXML(products) {
  let xml = '<?xml version="1.0" encoding="UTF-8"?>\n';
  xml += '<products>\n';
  
  products.forEach(function(product) {
    xml += '  <product>\n';
    xml += '    <id>' + escapeXML(product.id) + '</id>\n';
    xml += '    <name>' + escapeXML(product.name) + '</name>\n';
    xml += '    <description>' + escapeXML(product.description) + '</description>\n';
    xml += '    <price>' + escapeXML(product.price) + '</price>\n';
    xml += '    <image>' + escapeXML(product.image) + '</image>\n';
    xml += '    <category>' + escapeXML(product.category) + '</category>\n';
    xml += '  </product>\n';
  });
  
  xml += '</products>';
  return xml;
}

/**
 * Escape XML special characters
 * @param {string} text - Text to escape
 * @returns {string} - Escaped text
 */
function escapeXML(text) {
  if (text === null || text === undefined) {
    return '';
  }
  
  return String(text)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&apos;');
}

/**
 * Parse XML string to JavaScript object
 * @param {string} xmlString - XML string
 * @returns {object} - Parsed object
 */
function parseXMLString(xmlString) {
  const parser = new DOMParser();
  const xmlDoc = parser.parseFromString(xmlString, 'text/xml');
  
  // Check for parsing errors
  const parserError = xmlDoc.querySelector('parsererror');
  if (parserError) {
    throw new Error('XML parsing error: ' + parserError.textContent);
  }
  
  return xmlDoc;
}

