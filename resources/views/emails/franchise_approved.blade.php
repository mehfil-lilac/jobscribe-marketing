<!DOCTYPE html>
<html>
<head>
    <title>Franchise Application Approved</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
        <h2 style="color: #4F46E5;">Welcome to Our Network!</h2>
        <p>Dear {{ $franchise->name }},</p>
        
        <p>We are thrilled to inform you that your franchise application has been <strong>approved</strong>.</p>
        
        <p>You can now access your Partner Portal to continue the onboarding process (uploading your agreement and accessing training materials).</p>
        
        <div style="background: #f8fafc; padding: 15px; border-radius: 6px; margin: 20px 0;">
            <p style="margin: 0;"><strong>Login URL:</strong> <a href="{{ config('app.url') }}/login">{{ config('app.url') }}/login</a></p>
            <p style="margin: 10px 0 0 0;"><strong>Username:</strong> {{ $franchise->email }}</p>
            <p style="margin: 10px 0 0 0;"><strong>Temporary Password:</strong> {{ $password }}</p>
        </div>
        
        <p>Please log in and change your password as soon as possible.</p>
        
        <p>Best regards,<br>The Jobscribe Marketing Team</p>
    </div>
</body>
</html>
