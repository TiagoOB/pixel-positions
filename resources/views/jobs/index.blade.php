<x-layout>
   <div class="space-y-10">
		<section class="text-center pt-6">
			<h1 class="font-bold text-4xl">Let's Find Your Next Job</h1>

			{{-- <form action="" class="mt-6">
				<input type="text" placeholder="I'm looking for..." class="px-5 py-4 border border-white/10 rounded-xl bg-white/5 w-full max-w-xl">
			</form> --}}

			<x-forms.form action="/search" class="mt-6">
				<x-forms.input :label="false" name="q" placeholder="Web Developer..." />
			</x-forms.form>
		</section>

      <section class="pt-8">
         <x-section-heading>Featured Jobs</x-section-heading>
   
         <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8 mt-6">
            @foreach ($featuredJobs as $job)
					<x-job-card :$job />
				@endforeach
         </div>
      </section>
   
      <section>
         <x-section-heading>Tags</x-section-heading>
   
         <div class="mt-6 space-x-1">
				@foreach ($tags as $tag)
					<x-tag :$tag>{{ $tag->name }}</x-tag>
				@endforeach
         </div>
      </section>
   
      <section>
         <x-section-heading>Recent Jobs</x-section-heading>

         <div class="mt-6 space-y-3">
            @foreach ($jobs as $job)
					<x-job-card-wide :$job />
				@endforeach
         </div>
      </section>
   </div>
</x-layout>