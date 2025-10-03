@component('mail::message')
# Congratulations!

Your application (ID: {{ $application->id }}) has been approved.

Please find your admission card attached. Use it to appear in the admission process.

Thanks,<br>
{{ config('app.name') }}
@endcomponent
