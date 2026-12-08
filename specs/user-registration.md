## User Registration

## Description
Visitors can create a personal GymGlow account to manage their workouts.

## Functional Requirements
- Users can enter their name, email and password.
- All field are required. 
- The email address must be valid and unique.
- The password must contain at least 8 characters. 
- After successful registration, the user is redirected to the login page. 

## Security Requirements 
- Passwords must be hashed before storing.
- User input must be validated on the server. 
- Prepared statements must be used. 

## Acceptance Criteria
 - A new user can successfully register.
 - Dublicate email addresses are rejected.
 - Invalid or empty fields display an error.
 - Passwords are not stored as plain text.
 - The user is redirected after registration. 