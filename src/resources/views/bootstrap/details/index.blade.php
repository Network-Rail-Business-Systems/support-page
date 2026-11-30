@use(NetworkRailBusinessSystems\SupportPage\Forms\SupportDetail\SupportDetailForm)
@use(NetworkRailBusinessSystems\SupportPage\Models\SupportDetail)

<x-support-page::layout>
    <div class="col-12">
        <div class="d-flex justify-content-between flex-wrap">
            <h2 class="mb-4 font-weight-bold">{{ $title }}</h2>
        </div>
    </div>

    <div class="col-12">
        <section>
            <div>
                <p>This page allows you to manage Support Details.</p>
                <p>You can:</p>

                <ul>
                    <li>
                        <a href="{{ SupportDetail::formRoute() }}">
                            Create a new Support Detail
                        </a>
                    </li>

                    <li>
                        Manage existing Support Details
                    </li>
                </ul>

                <table class="table w-100">
                    <caption class="text-left" style="caption-side: top;">
                        <strong>
                            Existing Support Details
                        </strong>
                    </caption>
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Label</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($supportDetails as $supportDetail)
                            <tr>
                                <td>{{ $supportDetail->type }}</td>
                                <td>{{ $supportDetail->label }}</td>
                                <td>
                                    <a href="{{ route('forms.edit', [SupportDetailForm::key(), $supportDetail->id])}}">Edit</a>
                                </td>
                                <td>
                                    <a href="{{ route(SupportDetail::routeName('delete'), $supportDetail->id) }}">Delete</a>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    No Support Details exist
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-support-page::layout>
