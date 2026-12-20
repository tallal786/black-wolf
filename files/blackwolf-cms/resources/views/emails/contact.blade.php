<div style="font-family:Arial,sans-serif;max-width:560px;margin:auto;color:#111">
  <h2 style="margin:0 0 12px">New message from your website</h2>
  <p style="margin:4px 0"><strong>Name:</strong> {{ $contact->name }}</p>
  <p style="margin:4px 0"><strong>Email:</strong> {{ $contact->email }}</p>
  <p style="margin:4px 0"><strong>Subject:</strong> {{ $contact->subject }}</p>
  <hr style="border:0;border-top:1px solid #ddd;margin:16px 0">
  <p style="white-space:pre-wrap;line-height:1.6">{{ $contact->message }}</p>
  <hr style="border:0;border-top:1px solid #ddd;margin:16px 0">
  <p style="color:#666;font-size:12px">Reply to this email to respond directly to {{ $contact->name }}. Also saved in Admin &rarr; Messages.</p>
</div>
