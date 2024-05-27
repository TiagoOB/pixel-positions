<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta http-equiv="X-UA-Compatible" content="ie=edge">
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

   @vite(['resources/js/app.js', 'resources/css/app.css'])

   <title>Pixel Positions</title>
</head>
<body class="bg-black text-white font-hanken-grotesk pb-20">
   <div class="px-10">
      <nav class="flex justify-between items-center py-4 border-b border-white/25">
         <div>
            <a href="/">
               <img src="{{ Vite::asset('resources/images/logo.svg') }}" alt="Pixel Positions Logo">
            </a>
         </div>

         <div class="flex font-bold">
            <a href="">Jobs</a>
				<x-forms.divider-vertical />
            <a href="">Careers</a>
				<x-forms.divider-vertical />
            <a href="">Salaries</a>
				<x-forms.divider-vertical />
            <a href="">Companies</a>
         </div>
         
			@auth
				<div class="flex font-bold">
					<a href="/jobs/create">Post a Job</a>

					<x-forms.divider-vertical />

					<form method="POST" action="/logout">
						@csrf
						@method('DELETE')

						<button>Log Out</button>
					</form>
				</div>
			@endauth

			@guest
			<div class="flex font-bold">
            <a href="/login">Log In</a>

				<x-forms.divider-vertical />

            <a href="/register">Sign Up</a>
         </div>
			@endguest
         
      </nav>

      <main class="mt-10 max-w-[1100px] mx-auto">
         {{ $slot }}
      </main>
   </div>
</body>
</html>