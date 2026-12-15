# User Login and Logout

## Description

Registered users can log in to their personal GymGlow account and log out when they finish using the application.

## Funtional Requirements 

- Users can log in using their email and password. 
- Both fields are required.
- Users receive an error message if their credentials are incorrect.
- After successful login, users are redirected to the dashboard. 
- Users remain logged in through a session. 
- Users can log out. 

## Security Requirements

- Passwords must be verified using password_verify().
- User input must be validated on the server. 
- Prepared statements must be used. 
- CSRF protection must be implemented.
- Session ID must be regenerated  after successful login.
- The authentication session must be cleared after logout.

## Acceptance Criteria 

- Users can log in with correct credentials.
- Incorrect credentials are rejected.
- Empty fields display an error message.
- The session indentifies the logged-in user.
- Users can successfully log out. 