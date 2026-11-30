@use(NetworkRailBusinessSystems\SupportPage\Models\SupportDetail)

<x-support-page::layout>
    <div class="col-12">
        <div class="d-flex justify-content-between flex-wrap">
            <h2 class="mb-4 font-weight-bold">{{ $title }}</h2>
        </div>
    </div>

    <div class="col-12">
        <section>
            <div class="content">
                <p>Deleting this Support Detail will immediately remove it and all of its contents.</p>
                <p>This action cannot be undone.</p>
                <p><b>Do you want to continue?</b></p>
            </div>

            <form
                action="{{ route(SupportDetail::routeName($action), $supportDetail->id) }}"
                method="{{ $method }}"
            >
                @csrf

                <div class="d-flex">
                    <div class="mr-2">
                        <button
                            class="btn btn-danger"
                            type="submit"
                        >Delete</button>
                    </div>

                    <div>
                        <a class="btn btn-secondary" href="{{ route(SupportDetail::routeName('index')) }}">Cancel</a>
                    </div>
                </div>
            </form>
        </section>
    </div>
</x-support-page::layout>
