<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{subject}}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { width: 100%; max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; }
        .header { background-color: #2c3e50; color: #ffffff; padding: 10px 20px; text-align: center; }
        .content { padding: 20px; line-height: 1.6; color: #333333; }
        .footer { background-color: #f4f4f4; color: #666666; padding: 10px; text-align: center; font-size: 12px; }
        .button { display: inline-block; background-color: #3498db; color: #ffffff; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{header_title}}</h1>
        </div>
        <div class="content">
            {{email_content}}
        </div>
        <div class="footer">
            <p>&copy; <?php echo date("Y"); ?> Avatarmexchange. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
