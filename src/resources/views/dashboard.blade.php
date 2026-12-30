@php
    use App\Models\User;
    use App\Enums\UserStatus;

    $isAdmin = Auth::user()->hasRole('admin');

    $selectedUserId = request()->query('user');
    $selectedUser = $selectedUserId ? User::find($selectedUserId) : null;
    $selectedUserName = $selectedUser ? $selectedUser->first_name.' '.$selectedUser->last_name : '';
    $visibleUsersStatus = request('inactive') == 'true' ? UserStatus:: INACTIVE : UserStatus::ACTIVE;

    $groupedUsers = ($isAdmin && $users)
        ? $users
            ->filter(fn ($u) => $u->status == $visibleUsersStatus)
            ->groupBy(function ($u) {
                $lastName = trim((string) $u->last_name);
                return $lastName !== ''
                    ? mb_strtoupper(mb_substr($lastName, 0, 1, 'UTF-8'), 'UTF-8')
                    : '#';
            })
        : collect();

    $sharedQuery = array_filter([
        'sort' => $sort,
        'dir' => $dir,
        'inactive' => request('inactive'),
        'q' => request('q'),
        'type' => request('type'),
        'purpose' => request('purpose'),
        'date_from' => request('date_from'),
        'date_to' => request('date_to'),
    ], fn ($v) => $v !== null && $v !== '');

    $sharedQueryWithState = array_filter(
        $sharedQuery + ['state' => request('state')],
        fn ($v) => $v !== null && $v !== ''
    );

    $resetFiltersUrl = route('trip.index', array_filter([
        'filter' => request('filter'),
        'user' => request('user'),
        'user_type' => $selectedUserType?->value,
        'inactive' => request('inactive'),
        'sort' => $sort,
        'dir' => $dir,
    ], fn ($v) => $v !== null && $v !== ''));
@endphp

<x-layout>
    <div class="mb-3 btn-toolbar" role="toolbar">
        <div class="mr-2 btn-group">
            <x-link-button
              href="{{ $selectedUserId ? route('trip.create', ['user' => $selectedUserId]) : route('trip.create') }}">Pridať pracovnú cestu
                @if($isAdmin && $selectedUserName)
                    <x-slot:detail>
                        ako {{ $selectedUserName }}
                    </x-slot:detail>
                @endif
            </x-link-button>
        </div>

        @if($isAdmin)
            <div class="mr-2 btn-group">
                <x-button color="danger" modal="add-users">Pridať používateľov</x-button>
            </div>

        <div class="mr-2 btn-group">
            <x-link-button color="danger" href="{{ route('spp.manage') }}">ŠPP prvky</x-link-button>
        </div>

            <div class="mr-2 btn-group">
                @if(request('inactive')=='true')
                <x-link-button color="danger"
                href="{!!route('homepage', $sharedQueryWithState + ['filter'=>request('filter'),'user_type'=>$selectedUserType?->value,'inactive'=>'false'])!!}"
                >Aktívni používatelia</x-link-button>
                @else
                <x-link-button color="danger"
                href="{!!route('homepage', $sharedQueryWithState + ['filter'=>request('filter'),'user_type'=>$selectedUserType?->value,'inactive'=>'true'])!!}"
                >Neaktívni používatelia</x-link-button>
                @endif
            </div>

        @endif

        <div class="mr-2 btn-group">
            <x-link-button color="danger"
                href="{{route('instructions') }}">Návod
            </x-link-button>
        </div>
    </div>

    @if($isAdmin)
        <x-modals.add-user/>
        <x-modals.activate-user/>
        <x-modals.deactivate-user/>
    @endif

    <div class="row">
        @if($isAdmin)
            <div class="col-md-4">
                <x-content-box title="Prehľad {{request('inactive') == 'true' ? '(Neaktívni)' : '(Aktívni)'}}">
                    <x-overview-item :ref="route('homepage', $sharedQuery + ['filter' => 'all'])"><b>Všetky</b></x-overview-item>
                    <x-overview-item :ref="route('homepage', $sharedQuery + ['filter' => 'unconfirmed'])"><b>Nepotvrdené</b></x-overview-item>
                    <x-overview-item :ref="route('homepage', $sharedQuery + ['filter' => 'unaccounted'])"><b>Nevyúčtované</b></x-overview-item>

                    <div class="my-2"></div>

                    @foreach($userCategories as $category)
                        <x-overview-item
                            :ref="route('homepage', $sharedQueryWithState + ['user_type' => $category->value])"
                            class="{{ $selectedUserType === $category ? 'bg-secondary' : '' }}">
                            <b class="{{ $selectedUserType === $category ? 'text-white' : '' }}">{{ $category->labelPlural() }}</b>
                        </x-overview-item>
                    @endforeach

                    <div class="my-3"></div>

                    @forelse($groupedUsers as $letter => $letterUsers)
                        <div class="bg-light text-muted font-weight-bold small px-3 py-1 border-bottom">
                            {{ $letter }}
                        </div>
                        @foreach($letterUsers as $user)
                            <x-overview-item :ref="route('homepage', $sharedQueryWithState + ['user' => $user->id, 'user_type' => $selectedUserType?->value])">
                                {{$user->last_name.' '.$user->first_name.' ' }}
                            </x-overview-item>
                        @endforeach
                    @empty
                        <p class="text-muted px-3 py-2 mb-0 small">Žiadni používatelia.</p>
                    @endforelse
                    @if(request('user') != null)
                        <div class="mr-2 btn-group">
                            @if($selectedUser->status == UserStatus::ACTIVE)
                                <x-button color="danger" modal="deactivate-user">  Deaktivovať  používateľa {{$selectedUserName}}</x-button>
                            @else
                                <x-button color="danger" modal="activate-user">Aktivovať používateľa {{$selectedUserName}}</x-button>
                            @endif
                        </div>
                    @endif
                </x-content-box>
            </div>

        @endif

        <div class="{{$isAdmin ? 'col-md-8' : 'col-md'}}">
            <x-content-box title="Pracovné cesty">

                <form method="GET" action="{{ route('trip.index') }}">
                    <input type="hidden" name="filter" value="{{ request('filter') }}">
                    <input type="hidden" name="user" value="{{ request('user') }}">
                    <input type="hidden" name="user_type" value="{{ $selectedUserType?->value }}">
                    <input type="hidden" name="inactive" value="{{ request('inactive') }}">
                    <x-content-section title="Usporiadať cesty podľa">
                        <div class="form-row">
                            <div class="col-md-6 col-12 mb-2">
                                <select
                                    class="custom-select"
                                    name="sort"
                                    id="sort"
                                    onchange="this.form.dir.value = (this.value === 'place' ? 'asc' : 'desc'); this.form.submit();"
                                >
                                    <option value="date_created" {{ $sort === 'date_created' ? 'selected' : '' }}>Najnovšie pridané</option>
                                    <option value="date_start" {{ $sort === 'date_start' ? 'selected' : '' }}>Dátum začiatku</option>
                                    <option value="date_end" {{ $sort === 'date_end' ? 'selected' : '' }}>Dátum konca</option>
                                    <option value="place" {{ $sort === 'place' ? 'selected' : '' }}>Miesto</option>
                                    <option value="sofia_id" {{ $sort === 'sofia_id' ? 'selected' : '' }}>Identifikátor</option>
                                    <option value="state" {{ $sort === 'state' ? 'selected' : '' }}>Stav</option>
                                </select>
                            </div>
                            <div class="col-md-4 col-12 mb-2">
                                <select
                                    class="custom-select"
                                    name="dir"
                                    id="dir"
                                    onchange="this.form.submit();"
                                >
                                    <option value="desc" {{ $dir === 'desc' ? 'selected' : '' }}>Zostupne ↓</option>
                                    <option value="asc" {{ $dir === 'asc' ? 'selected' : '' }}>Vzostupne ↑</option>
                                </select>
                            </div>
                        </div>
                    </x-content-section>

                    <x-content-section title="Filtrovať cesty">
                        <div class="form-row">
                            <div class="col-12 mb-2">
                                <input
                                    type="text"
                                    class="form-control"
                                    name="q"
                                    value="{{ request('q') }}"
                                    placeholder="{{ $isAdmin ? 'Hľadať podľa miesta, ID alebo mena...' : 'Hľadať podľa miesta alebo ID...' }}"
                                >
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-lg-4 col-sm-6 col-12 mb-2">
                                <select class="custom-select" name="state" onchange="if (this.value !== '') { this.form.filter.value = ''; }">
                                    <option value="">Stav: všetky</option>
                                    @foreach($tripStates as $stateOption)
                                        <option value="{{ $stateOption->value }}" {{ (string) request('state') === (string) $stateOption->value && request('state') !== null && request('state') !== '' ? 'selected' : '' }}>
                                            {{ $stateOption->inSlovak() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-4 col-sm-6 col-12 mb-2">
                                <select class="custom-select" name="type">
                                    <option value="">Typ: všetky</option>
                                    @foreach($tripTypes as $typeOption)
                                        <option value="{{ $typeOption->value }}" {{ (string) request('type') === (string) $typeOption->value && request('type') !== null && request('type') !== '' ? 'selected' : '' }}>
                                            {{ $typeOption->inSlovak() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-4 col-sm-12 col-12 mb-2">
                                <select class="custom-select" name="purpose">
                                    <option value="">Účel: všetky</option>
                                    @foreach($tripPurposes as $purposeOption)
                                        <option value="{{ $purposeOption->id }}" {{ (string) request('purpose') === (string) $purposeOption->id ? 'selected' : '' }}>
                                            {{ $purposeOption->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-row align-items-end">
                            <div class="col-sm-6 col-12 mb-2">
                                <label class="small text-muted mb-1" for="date_from">Od</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
                            </div>
                            <div class="col-sm-6 col-12 mb-2">
                                <label class="small text-muted mb-1" for="date_to">Do</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-1">
                            <button type="submit" class="btn btn-dark mr-2">Filtrovať</button>
                            @if($hasActiveFilters)
                                <a href="{{ $resetFiltersUrl }}" class="btn btn-outline-secondary">Zrušiť</a>
                            @endif
                        </div>
                    </x-content-section>
                </form>

                @forelse ($trips as $trip)
                    @php
                        $user = $trip->user;
                        $fullName = $user->first_name.' '.$user->last_name;
                        $sofiaId = $trip->sofia_id == null ? '0000' : $trip->sofia_id;
                        $dates = $trip->datetime_start->format('d.m.Y').' - '.$trip->datetime_end->format('d.m.Y');
                    @endphp
                    <x-trip-list-item :trip="$trip"/>
                    @empty
                        <p>Zoznam ciest je momentálne prázdny.</p>
                @endforelse

                <div class="d-flex justify-content-end">
                    {{$trips->links()}}
                </div>
            </x-content-box>
        </div>
    </div>

</x-layout>
