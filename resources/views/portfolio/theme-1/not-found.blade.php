<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Not Found</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Theme Color -->
  <style>
    :root {
      --theme-color: #00dbac;
    }
    
    /* Custom Backdrop Blur */
    .backdrop-blur {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(255, 255, 255, 0.6); /* Semi-transparent white background */
      backdrop-filter: blur(8px); /* Blur effect */
      z-index: 10; /* Ensure it's behind modal */
    }
  </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen relative">
  <!-- Custom White Blurred Backdrop -->
  <div class="backdrop-blur"></div>

  <!-- Modal -->
  <div class="relative bg-white shadow-lg rounded-lg p-8 text-center z-20 max-w-lg mx-4">
    <div class="text-6xl mb-4 animate-bounce">😕</div>
    <h1 class="text-2xl font-bold text-gray-800 mb-2">User Not Found</h1>
    <p class="text-gray-600 mb-6">
      Oops! We couldn't find the user you were looking for. <br>
      Please double-check the username and try again.
    </p>
 
  </div>
</body>
</html>
