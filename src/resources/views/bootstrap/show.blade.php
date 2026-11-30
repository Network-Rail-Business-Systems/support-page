@use(NetworkRailBusinessSystems\SupportPage\Forms\SupportDetail\Questions\TypeQuestion)

<x-support-page::layout>
    <div class="col-12">
        <div class="d-flex justify-content-between flex-wrap">
            <h1 class="mb-4 font-weight-bold">{{ $title }}</h1>
        </div>
    </div>

    <div class="col-12">
        <section>
            <div class="content">
                <div class="row">
                    <section class="col-12 col-md-8">
                        @foreach($groups as $type => $group)
                            <x-support-page::support-group
                                description="{{ TypeQuestion::DESCRIPTIONS[$type] }}"
                                :group="$group"
                                title="{{ TypeQuestion::OPTIONS[$type] }}"
                            />
                        @endforeach
                    </section>

                    <section class="col-12 col-md-4">
                        <aside>
                            <p class="font-weight-bold"><b>System details</b></p>
                            <x-support-page::support-summary-list :list="$list" />
                        </aside>
                    </section>
                </div>
            </div>
        </section>
    </div>
</x-support-page::layout>
