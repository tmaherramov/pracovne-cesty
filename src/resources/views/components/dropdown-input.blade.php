@props(['name', 'values', 'label' => '', 'selected' => '', 'disabled' => false, 'control' => '', 'copyable' => false, 'grouped' => false, 'pinnedValues' => []])

@if($grouped)
    @php
        $groupedValues = collect($values)
            ->sortBy(fn ($value) => mb_strtolower(trim(explode(' - ', $value, 2)[1] ?? $value)))
            ->groupBy(function ($value) {
                $groupName = trim(explode(' - ', $value, 2)[1] ?? $value);
                return mb_strtoupper(mb_substr($groupName, 0, 1));
            }, true)
            ->sortKeys();
    @endphp
@endif

<div class="form-group"
    @if($copyable)
        x-data="{ copied: false, async copySelected() {
            const option = this.$refs.select.selectedOptions[0];
            if (!option) return;
                const sppSymbol = option.text.trim().split(' - ')[0];
                await navigator.clipboard.writeText(sppSymbol);
            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        } }"
    @endif
>
    @if ($label != '')
        <div class="d-flex align-items-center justify-content-between">
            <label for="{{ $name }}">{{ $label }}</label>
            @if($copyable)
                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 mb-2" @click="copySelected()">
                    Kopírovať
                </button>
            @endif
        </div>
    @elseif($copyable)
        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 mb-2" @click="copySelected()">
            Kopírovať
        </button>
    @endif

    <select
        class="custom-select"
        name="{{ $name }}"
        id="{{ $name }}"
        @if($copyable) x-ref="select" @endif
        @disabled($disabled)
        {{ $control != "" ? 'x-model='.$control : '' }}
    >
        @foreach ($pinnedValues as $id => $optionName)
            <option value="{{ $id }}" @selected(old($name, $selected) == $id)>{{ $optionName }}</option>
        @endforeach

        @if($grouped)
            @foreach ($groupedValues as $group => $options)
                <optgroup label="{{ $group }} ">
                    @foreach ($options as $id => $optionName)
                        <option
                            value="{{ $id }}"
                            @selected(old($name, $selected) == $id)
                        >
                            {{ $optionName }}
                        </option>
                    @endforeach
                </optgroup>
            @endforeach
        @else
            @foreach ($values as $id => $name)
                <option
                    value="{{ $id }}"
                    @selected(old($name, $selected) == $id)
                >
                    {{ $name }}
                </option>
            @endforeach
        @endif
    </select>
    @if($copyable)
        <small class="text-success" role="status" x-cloak x-show="copied">ŠPP skopírované</small>
    @endif
</div>
