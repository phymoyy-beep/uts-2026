<div class="container py-5">

    <h1 class="mb-4">
        Contact Me
    </h1>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    <form wire:submit="submit">

        <div class="mb-3">

            <label class="form-label">
                Nama
            </label>

            <input
                type="text"
                wire:model="name"
                class="form-control"
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Email
            </label>

            <input
                type="email"
                wire:model="email"
                class="form-control"
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Subject
            </label>

            <input
                type="text"
                wire:model="subject"
                class="form-control"
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Message
            </label>

            <textarea
                wire:model="message"
                class="form-control"
                rows="6"
            ></textarea>

        </div>

        <button
            type="submit"
            class="btn btn-primary"
        >
            Kirim
        </button>

    </form>

</div>