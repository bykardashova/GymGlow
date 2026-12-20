# Access Control

## Functional Requirements
- Visitors can access the homepage, registration and login.
- Only logged-in users can access private pages.
- Users can only access and manage their own workouts.
- Unauthenticated users are redirected to the login page.

## Security Requirements
- Use sessions to identify logged-in users.
- Check workout ownership before viewing, editing or deleting data.
- Protect private routes on the server.

## Acceptance Criteria
- Guests cannot access private pages.
- Logged-in users can access their dashboard.
- Users cannot access another user's personal data.
- Private pages are inaccessible after logout.