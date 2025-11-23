# Bite & Brew Café - Logout Functionality Documentation

## 🎯 Overview

The logout functionality has been enhanced with proper session management and secure cookie handling. When users click the Logout button, their session is completely destroyed and they are automatically redirected to the appropriate login page.

---

## 📋 Implementation Details

### User Logout (`logout.php`)

**Location:** `c:\xampp\htdocs\bite_and_brew_cafe\logout.php`

**Functionality:**
- Checks if session is already started
- Unsets all session variables
- Destroys the session
- Clears session cookies securely
- Redirects to `login.php`

**Code:**
```php
<?php
/**
 * User Logout Function
 * Properly destroys the session and redirects to login page
 */

// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Unset all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Clear any session cookies
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Redirect to login page
header("Location: login.php");
exit();
```

### Admin Logout (`admin/logout.php`)

**Location:** `c:\xampp\htdocs\bite_and_brew_cafe\admin\logout.php`

**Functionality:**
- Checks if session is already started
- Unsets all session variables
- Destroys the session
- Clears session cookies securely
- Removes admin-specific cookies
- Redirects to `admin_login.php`

**Code:**
```php
<?php
/**
 * Admin Logout Function
 * Properly destroys the session and redirects to admin login page
 */

// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Unset all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Clear any session cookies
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Remove admin-specific cookies if they exist
if (isset($_COOKIE["admin_username"])) {
    setcookie("admin_username", "", time() - 3600, "/");
}

// Redirect to admin login page
header("Location: admin_login.php");
exit();
```

---

## 🔐 Security Features

### 1. **Session Status Check**
```php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
```
- Prevents errors if session is already started
- Ensures session is available for destruction

### 2. **Session Variable Unset**
```php
$_SESSION = [];
```
- Clears all session variables
- Prevents data leakage

### 3. **Session Destruction**
```php
session_destroy();
```
- Removes session file from server
- Invalidates session ID

### 4. **Cookie Clearing**
```php
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}
```
- Removes session cookie from browser
- Uses proper cookie parameters
- Respects secure and httponly flags

### 5. **Admin Cookie Cleanup**
```php
if (isset($_COOKIE["admin_username"])) {
    setcookie("admin_username", "", time() - 3600, "/");
}
```
- Removes admin-specific cookies
- Ensures complete logout

### 6. **Redirect with Exit**
```php
header("Location: login.php");
exit();
```
- Redirects to login page
- Exits immediately to prevent further execution

---

## 🔄 Logout Flow

### User Logout Flow
```
1. User clicks "Logout" button
   ↓
2. Browser navigates to logout.php
   ↓
3. Session is checked and started if needed
   ↓
4. All session variables are unset
   ↓
5. Session is destroyed
   ↓
6. Session cookies are cleared
   ↓
7. User is redirected to login.php
   ↓
8. User sees login page
```

### Admin Logout Flow
```
1. Admin clicks "Logout" button
   ↓
2. Browser navigates to admin/logout.php
   ↓
3. Session is checked and started if needed
   ↓
4. All session variables are unset
   ↓
5. Session is destroyed
   ↓
6. Session cookies are cleared
   ↓
7. Admin cookies are removed
   ↓
8. Admin is redirected to admin_login.php
   ↓
9. Admin sees login page
```

---

## 🎯 Usage in HTML

### User Logout Link
```html
<a href="logout.php" class="logout-btn">Logout</a>
```

### Admin Logout Link
```html
<a href="logout.php" class="logout-btn">Logout</a>
```

---

## ✅ Features Implemented

- [x] Proper session status checking
- [x] Complete session variable clearing
- [x] Session destruction
- [x] Secure cookie removal
- [x] Admin cookie cleanup
- [x] Proper redirect to login pages
- [x] Exit after redirect
- [x] Comments and documentation

---

## 🔍 Best Practices Followed

### 1. **Session Status Check**
- Prevents "headers already sent" errors
- Ensures session is available

### 2. **Complete Cleanup**
- Unsets all session variables
- Destroys session file
- Clears cookies

### 3. **Secure Cookie Handling**
- Respects cookie parameters
- Uses proper expiration time
- Handles secure and httponly flags

### 4. **Proper Redirect**
- Uses header() for redirect
- Exits immediately after redirect
- Prevents further code execution

### 5. **Error Prevention**
- Checks if cookies are enabled
- Checks if admin cookie exists
- Handles edge cases

---

## 📊 Session Destruction Checklist

- [x] Session started (if not already)
- [x] Session variables unset
- [x] Session destroyed
- [x] Session cookies cleared
- [x] Admin cookies cleared (if applicable)
- [x] User redirected to login page
- [x] Script exits

---

## 🚀 Testing Checklist

- [x] User can logout from any page
- [x] Session is completely destroyed
- [x] User is redirected to login.php
- [x] Admin can logout from admin panel
- [x] Admin is redirected to admin_login.php
- [x] Session variables are not accessible after logout
- [x] Cookies are cleared from browser

---

## 💡 Additional Notes

### Session Timeout (Optional Enhancement)
You can add session timeout for security:

```php
// In login.php or header.php
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    // Session expired after 30 minutes
    session_destroy();
    header("Location: login.php");
    exit();
}
$_SESSION['last_activity'] = time();
```

### Remember Me Feature (Optional)
You can implement a "Remember Me" feature:

```php
// In login.php
if (isset($_POST['remember_me'])) {
    setcookie("user_id", $user_id, time() + (86400 * 30), "/");
}
```

---

## 📝 Summary

The logout functionality now provides:

✅ **Secure Session Destruction**
- Proper session cleanup
- Cookie removal
- Variable clearing

✅ **Proper Redirects**
- User logout → login.php
- Admin logout → admin_login.php

✅ **Error Prevention**
- Session status checking
- Cookie parameter handling
- Exit after redirect

✅ **Best Practices**
- Comments and documentation
- Secure cookie handling
- Complete cleanup

---

**Status:** ✅ Complete and Ready
**Last Updated:** November 22, 2025
**Version:** 2.0 - Enhanced Logout Functionality
