<fieldset class="mb-3">
    <legend>Information</legend>

    <x-playground::forms.column
        column="title"
        label="Title"
        :autocomplete="false"
        :rules="[
            'required' => true,
            'maxlength' => 255,
        ]"
    >
        You should provide a
        <strong>title.</strong>
    </x-playground::forms.column>

    <x-playground::forms.column
        column="label"
        label="Label"
        :autocomplete="false"
        :rules="[
            'required' => false,
            'maxlength' => 255,
        ]"
    ></x-playground::forms.column>

    <x-playground::forms.column
        column="slug"
        label="SLUG"
        :autocomplete="false"
        :rules="[
            'required' => !empty($_method) && 'patch' === $_method,
            'maxlength' => 255,
        ]"
    />

    <x-playground::forms.column
        column="ticket_type"
        label="Ticket Type"
        :rules="['maxlength' => 255]"
    />

    @if ("post" === $_method)
        <x-playground::forms.column-select
            column="project_id"
            key="title"
            label="Project"
            :records="\Playground\Matrix\Models\Project::all()->toArray()"
        />
    @endif

    <x-playground::forms.column-select
        column="sprint_id"
        key="title"
        label="Sprint"
        :records="\Playground\Matrix\Models\Sprint::all()->toArray()"
    />

    @php
        if ("patch" === $_method) {
            $parents = Playground\Matrix\Models\Ticket::where("id", "!=", $data->id)->get();
        } else {
            $parents = Playground\Matrix\Models\Ticket::isNotClosed()
                ->isActive()
                ->get();
        }
    @endphp

    @if ($parents->isEmpty())
        <input type="hidden" name="parent_id" value="" />
    @else
        <x-playground::forms.column-select
            column="parent_id"
            key="label"
            label="Ticket"
            :records="$parents->toArray()"
        />
    @endif
</fieldset>
