Dear {{ $user->username }},

Good day!

This is a reminder that the your document(s) that you have submitted to us are set to expire soon.

To avoid any disruptions or inconveniences, please take the necessary steps to renew or update the document(s) before the expiration date. If you need any assistance or have any questions, feel free to reach out to us.

{{ $expired_files }}

{{ $msg }}

{{ route('approver.login') }}

Thank you and hoping for your prompt action on this matter!


Regards,
Philsaga