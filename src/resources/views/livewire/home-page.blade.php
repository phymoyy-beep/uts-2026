<div>

    {{-- HERO --}}

    <section class="py-5">

        <div class="container py-5">

            <div class="row align-items-center">

                <div class="col-lg-7">

                    <span
                        class="badge px-3 py-2 mb-4"
                        style="
                            background: rgba(255,45,32,.15);
                            color:#FF2D20;
                            border:1px solid rgba(255,45,32,.3);
                        "
                    >
                        Fullstack Laravel Developer
                    </span>

                    <h1
                        class="fw-bold mb-4"
                        style="
                            font-size:72px;
                            line-height:1.1;
                            color:#E6EDF3;
                        "
                    >
                        {{ $portfolio?->name }}
                    </h1>

                    <h3
                        class="mb-4"
                        style="color:#FF2D20;"
                    >
                        {{ $portfolio?->title }}
                    </h3>

                    <p
                        class="mb-4"
                        style="
                            color:#8B949E;
                            font-size:22px;
                            max-width:700px;
                        "
                    >
                        {{ $portfolio?->bio }}
                    </p>

                    <div class="d-flex gap-3 flex-wrap">

                        <a
                            href="/projects"
                            class="btn btn-primary btn-lg"
                        >
                            View Projects
                        </a>

                        <a
                            href="/contact"
                            class="btn btn-outline-light btn-lg"
                        >
                            Contact Me
                        </a>

                    </div>

                </div>

                <div class="col-lg-5 text-center">

                    @if($portfolio?->photo)

                        <img
                            src="{{ asset('storage/' . $portfolio->photo) }}"
                            alt="{{ $portfolio->name }}"
                            class="hero-photo shadow-lg"
                        >

                    @else

                        <img
                            src="https://ui-avatars.com/api/?name={{ urlencode($portfolio?->name ?? 'Portfolio') }}&size=400"
                            class="hero-photo shadow-lg"
                        >

                    @endif

                </div>

            </div>

        </div>

    </section>

    {{-- STATS --}}

    <section class="pb-5">

        <div class="container">

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="stats-card text-center">

                        <h2
                            class="fw-bold"
                            style="color:#FF2D20;"
                        >
                            {{ $projects->count() }}
                        </h2>

                        <p class="mb-0 text-secondary">
                            Projects
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="stats-card text-center">

                        <h2
                            class="fw-bold"
                            style="color:#58A6FF;"
                        >
                            {{ $skills->count() }}
                        </h2>

                        <p class="mb-0 text-secondary">
                            Skills
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="stats-card text-center">

                        <h2
                            class="fw-bold"
                            style="color:#3FB950;"
                        >
                            Laravel
                        </h2>

                        <p class="mb-0 text-secondary">
                            Main Framework
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    {{-- SKILLS --}}

    <section class="py-5">

        <div class="container">

            <div class="text-center mb-5">

                <h2 class="fw-bold">
                    Tech Stack
                </h2>

                <p class="text-secondary">
                    Technology yang saya gunakan
                </p>

            </div>

            <div class="row">

                <div class="col-lg-8 mx-auto">

                    @foreach($skills as $skill)

                        <div class="mb-4">

                            <div class="d-flex justify-content-between mb-2">

                                <span class="fw-bold">
                                    {{ $skill->name }}
                                </span>

                                <span class="text-secondary">
                                    {{ $skill->percentage }}%
                                </span>

                            </div>

                            <div class="progress">

                                <div
                                    class="progress-bar"
                                    role="progressbar"
                                    style="width: {{ $skill->percentage }}%;"
                                >
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    </section>

    {{-- PROJECTS --}}

    <section class="py-5">

        <div class="container">

            <div class="text-center mb-5">

                <h2 class="fw-bold">
                    Featured Projects
                </h2>

                <p class="text-secondary">
                    Project yang pernah saya kerjakan
                </p>

            </div>

            <div class="row">

                @forelse($projects as $project)

                    <div class="col-lg-4 mb-4">

                        <div class="card project-card h-100">

                            @if($project->thumbnail)

                                <img
                                    src="{{ asset('storage/' . $project->thumbnail) }}"
                                    class="card-img-top"
                                    style="
                                        height:220px;
                                        object-fit:cover;
                                    "
                                >

                            @endif

                            <div class="card-body">

                                <h5 class="fw-bold mb-3">
                                    {{ $project->title }}
                                </h5>

                                <p class="text-secondary">

                                    {{ $project->tech_stack }}

                                </p>

                                <span class="badge-tech">

                                    {{ $project->status }}

                                </span>

                                <div class="mt-4">

                                    <a
                                        href="/projects/{{ $project->slug }}"
                                        class="btn btn-primary"
                                    >
                                        View Detail
                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="alert alert-dark">

                            Belum ada project.

                        </div>

                    </div>

                @endforelse

            </div>

        </div>

    </section>

    {{-- CTA --}}

    <section class="py-5">

        <div class="container">

            <div
                class="text-center p-5 section-card"
            >

                <h2 class="fw-bold mb-3">

                    Let's Build Something Great

                </h2>

                <p class="text-secondary mb-4">

                    Terbuka untuk freelance,
                    internship, maupun project collaboration.

                </p>

                <a
                    href="/contact"
                    class="btn btn-primary btn-lg"
                >
                    Contact Me
                </a>

            </div>

        </div>

    </section>

</div>