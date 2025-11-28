<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <link href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css" rel="stylesheet">
</head>
<body>
<img src="/assets/Veracityhub_clearbackground.png" style=" display: block; margin: 0 auto; max-height: 175px;" />
<div id="swagger-ui"></div>
<script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
<script>
    const ui = SwaggerUIBundle({
        url: @json($specUrl),
        dom_id: '#swagger-ui',
        presets: [
            SwaggerUIBundle.presets.apis
        ],
        layout: "BaseLayout"
    });
</script>
</body>
</html>
