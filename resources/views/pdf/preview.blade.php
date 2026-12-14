
<!DOCTYPE html>
<html>
<head>
    <title>PDF Preview</title>
</head>
<body>
    <iframe src="{{ route('pdf.preview', ['filename' => $reciboId]) }}" style="width: 100%; height: 100vh;"></iframe>
    
    <script>
        // Close the tab after 5 seconds (adjust as needed)
        setTimeout(() => {
            window.close();
            window.opener.location.reload(); // Reload the parent window
        }, 10000);
    </script>
</body>
</html>
