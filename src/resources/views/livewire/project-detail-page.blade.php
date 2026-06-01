<div>

    <section class="py-5">

        <div class="container">

            <div class="mb-4">

                <a
                    href="/projects"
                    class="btn btn-outline-secondary"
                >
                    ← Back To Projects
                </a>

            </div>

            <div class="card border-0 shadow-sm">

                @if($project->thumbnail)

                    <img
                        src="{{ asset('storage/' . $project->thumbnail) }}"
                        alt="{{ $project->title }}"
                        class="card-img-top"
                        style="max-height:500px;object-fit:cover;"
                    >

                @endif

                <div class="card-body p-4">

                    <h1 class="fw-bold mb-3">
                        {{ $project->title }}
                    </h1>

                    <div class="mb-3">

                        <strong>
                            Tech Stack :
                        </strong>

                        {{ $project->tech_stack }}

                    </div>

                    <div class="mb-4">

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

                    </div>

                    <hr>

                    <div>

                        {!! $project->description !!}

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>