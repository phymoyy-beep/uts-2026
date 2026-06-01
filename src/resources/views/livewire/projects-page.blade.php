<div>

    <section class="py-5 bg-light">

        <div class="container">

            <div class="text-center mb-5">

                <h1 class="fw-bold">
                    My Projects
                </h1>

                <p class="text-muted">
                    Kumpulan project yang pernah saya kerjakan
                </p>

            </div>

            <div class="row">

                @forelse($projects as $project)

                    <div class="col-lg-4 col-md-6 mb-4">

                        <div class="card h-100 border-0 shadow-sm">

                            @if($project->thumbnail)

                                <img
                                    src="{{ asset('storage/' . $project->thumbnail) }}"
                                    alt="{{ $project->title }}"
                                    class="card-img-top"
                                    style="height:250px;object-fit:cover;"
                                >

                            @else

                                <img
                                    src="https://placehold.co/600x400"
                                    alt="{{ $project->title }}"
                                    class="card-img-top"
                                >

                            @endif

                            <div class="card-body">

                                <h5 class="fw-bold">
                                    {{ $project->title }}
                                </h5>

                                <p class="text-muted small">
                                    {{ $project->tech_stack }}
                                </p>

                                @if($project->status === 'Completed')

                                    <span class="badge bg-success">
                                        {{ $project->status }}
                                    </span>

                                @elseif($project->status === 'Development')

                                    <span class="badge bg-warning text-dark">
                                        {{ $project->status }}
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        {{ $project->status }}
                                    </span>

                                @endif

                                <div class="mt-3">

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

                        <div class="alert alert-info">

                            Belum ada project yang ditambahkan.

                        </div>

                    </div>

                @endforelse

            </div>

        </div>

    </section>

</div>