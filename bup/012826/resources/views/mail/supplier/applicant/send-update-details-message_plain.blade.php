Dear {{ $user->username }},

Good day!

We hope this message finds you well.

As part of our ongoing efforts to ensure the accuracy and security of our records, we kindly request you to update your profile details at your earliest convenience. Keeping your information up-to-date helps us provide you with the best possible service and ensures that you receive important notifications without delay.

To update your profile:
1. Log in to your account on our website.
2. Navigate to the "My Account" section.
3. Click "Update Profile" menu.
4. Update and Save the changes.

Your login credentials
Username: {{ $user->email }}
Password: password

{{ route('approver.login') }}

Thank you for your prompt attention to this matter.

Best regards,
Philsaga