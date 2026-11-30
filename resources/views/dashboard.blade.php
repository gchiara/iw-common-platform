<x-app-layout>
<x-slot name="header">
    <h2 class="text-white leading-tight">
        DATASETS
    </h2>
    <div class="header-description">
    Welcome to the Integrity Watch Data hub: a central database containing every dataset collected, cleaned, and harmonised for our Integrity Watch platforms. You can sort directly by country, use the search function for specific type of data and directly download the full datasets. The datahub will be regularly updated with new datasets as they are published on their respective Integrity Watch platform. Our aim is to foster further research and better understanding into the use of data to foster political integrity, transparency, and accountability in public institutions. Should you have any questions or would like to share your thoughts, feel free to reach out to our dedicated teams: <a href="mailto:datahub@transparency.org">datahub@transparency.org</a>
    </div>
    <div class="header-disclaimer">
    <strong>Disclaimer:</strong> all information and data used by Integrity Watch platforms are gathered from publicly available sources from institutional websites. Datasets may have been cleaned and harmonised for the purpose of well-functioning of the platforms. Transparency International and association national chapters bear no responsibility for the accuracy of the original data. Please consult the “about” sections of each Integrity Watch platform for more information on datasets provided here. The complete list of platforms is available on the homepage of Integrity Watch Data Hub.
    </div>
</x-slot>

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Text filter -->
        <div class="filters-container text-filter-container">
            <form action="/dashboard" class="block">
                <input type="text" name="search_text" id="search_text" value="{{ $search_text ?? '' }}" placeholder="Search datasets..." />
                <button type="submit" name="filter" value="true" formmethod="POST" class="btn-default btn-country-filter focus:outline-none focus:shadow-outline">
                    Search
                </button>
                {{ csrf_field() }}
            </form>
        </div>
        <!-- Filters -->
        <div class="filters-container">
            @foreach($countries as $country)
            <form action="/dashboard" class="inline-block">
                <input type="hidden" name="country" value="{{ $country }}">
                @if($selected_country == $country)
                    <button type="submit" name="filter" value="true" formmethod="POST" class="btn-default btn-country-filter active focus:outline-none focus:shadow-outline">
                        {{ $country }}
                    </button>
                @else
                    <button type="submit" name="filter" value="true" formmethod="POST" class="btn-default btn-country-filter focus:outline-none focus:shadow-outline">
                        {{ $country }}
                    </button>
                @endif
                {{ csrf_field() }}
            </form>
            @endforeach
            <form action="/dashboard" class="inline-block">
                @if($selected_country == '')
                <button type="submit" name="filter" value="true" formmethod="POST" class="btn-default btn-country-filter active focus:outline-none focus:shadow-outline">
                    View All
                </button>
                @else
                <button type="submit" name="filter" value="true" formmethod="POST" class="btn-default btn-country-filter focus:outline-none focus:shadow-outline">
                    View All
                </button>
                @endif
                {{ csrf_field() }}
            </form>
        </div>
        <!-- Main -->
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-sm p-5">
            <div class="flex list-top-area">
                @if($selected_country and $selected_country !== '')
                    <div class="list-title flex-auto text-2xl mb-4">Datasets - {{ $selected_country }}
                        <div class="list-count-text">Datasets available: {{ $datasets_num }}</div>
                    </div>
                @elseif($search_text and $search_text !== '')
                    <div class="list-title flex-auto text-2xl mb-4">Datasets containing
                        <div class="list-count-text"><i>"{{ $search_text }}"</i></div>
                        <div class="list-count-text">Datasets available: {{ $datasets_num }}</div>
                    </div>
                @else
                    <div class="list-title flex-auto text-2xl mb-4">Datasets - All
                        <div class="list-count-text">Datasets available: {{ $datasets_num }}</div>
                    </div>
                @endif
                
                <div class="list-actions-container flex-auto text-right mt-2">
                    @if (auth()->user()->isAdmin() or auth()->user()->isEditor())
                        <a href="/dataset" class="btn-default btn-large mb-2">
                            <i class="fas fa-plus btn-icon-medium"></i>Add new Dataset
                        </a>
                        <a href="/download-datasets-list" class="btn-default btn-large">
                            <i class="fas fa-download btn-icon-medium"></i>Download list (CSV)
                        </a>
                    @endif
                </div>
            </div>
            <!-- Data table -->
            <table class="data-entry-table w-full text-md rounded mb-4">
                <thead>
                    <tr class="border-b">
                        <th class="text-left p-3 px-5">DATASET</th>
                        <th class="text-left p-3 px-5">COUNTRY</th>
                        <th class="actions-column text-right p-3 px-5">
                            @if (auth()->user()->isAdmin() or auth()->user()->isEditor())
                            ACTIONS
                            @else
                            DOWNLOAD
                            @endif
                        </th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach($datasets as $dataset)
                    <tr class="border-b">
                        <td class="p-3 px-5">
                            <div class="data-entry-title">{{$dataset->title}}</div>
                            @if($dataset->type == 'file')
                            <div class="data-entry-type data-entry-type-file">Downloadable file</div>
                            @endif
                            @if($dataset->type == 'url')
                            <div class="data-entry-type data-entry-type-url">External link</div>
                            <div class="data-entry-url">{{$dataset->url}}</div>
                            @endif
                            <div class="data-entry-description">{{$dataset->description}}</div>
                            @if (auth()->user()->isAdmin() or auth()->user()->isEditor())
                                <div class="data-entry-downloads"><strong>Downloads:</strong> {{$dataset->downloads_count}}</div>
                            @endif
                            <div class="data-entry-date"><strong>Last updated on:</strong> {{$dataset->updated_at}}</div>
                        </td>
                        <td class="p-3 px-5">
                        {{$dataset->country}}
                        </td>
                        <td class="text-right p-3 px-5">
                            @if($dataset->type == 'file')
                            <a href="download-dataset/{{$dataset->id}}" class="btn-default mr-1 focus:outline-none focus:shadow-outline">
                                <i class="fas fa-download btn-icon-only"></i>
                            </a>
                            @endif
                            @if($dataset->type == 'url')
                            <a href="link-dataset/{{$dataset->id}}" target="_blank" class="btn-default mr-1 focus:outline-none focus:shadow-outline">
                                <i class="fas fa-link btn-icon-only"></i>
                            </a>
                            @endif
        
                            @can('edit-dataset', $dataset)
                            <a href="/dataset/{{$dataset->id}}" name="edit" class="btn-default mr-1 focus:outline-none focus:shadow-outline">
                                <i class="fas fa-pen btn-icon-small"></i>Edit
                            </a>
                            <form action="/dataset/{{$dataset->id}}" class="inline-block">
                                <button type="submit" name="delete" formmethod="POST" class="btn-default btn-red focus:outline-none focus:shadow-outline" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash btn-icon-small"></i>Delete
                                </button>
                                {{ csrf_field() }}
                            </form>
                            @endcan
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <!-- Data boxes - mobile -->
            <div class="data-entry-boxes-container">
                <div class="grid grid-cols-1 md:grid-cols-2 sm:grid-cols-2">
                    @foreach ($datasets as $dataset)
                    <div class="data-box">
                        <div class="data-box-inner">
                            <div class="data-entry-title">{{$dataset->title}}</div>
                            @if($dataset->type == 'file')
                            <div class="data-entry-type data-entry-type-file">Downloadable file</div>
                            @endif
                            @if($dataset->type == 'url')
                            <div class="data-entry-type data-entry-type-url">External link</div>
                            <div class="data-entry-url">{{$dataset->url}}</div>
                            @endif
                            <div class="data-entry-country"><strong>{{$dataset->country}}</strong></div>
                            <div class="data-entry-description">{{$dataset->description}}</div>
                            @if (auth()->user()->isAdmin() or auth()->user()->isEditor())
                                <div class="data-entry-downloads"><strong>Downloads:</strong> {{$dataset->downloads_count}}</div>
                            @endif
                            <div class="data-entry-date"><strong>Last updated on:</strong> {{$dataset->updated_at}}</div>
                            <div class="data-box-actions">
                                @if($dataset->type == 'file')
                                <a href="download-dataset/{{$dataset->id}}" class="btn-default mr-1 focus:outline-none focus:shadow-outline">
                                    <i class="fas fa-download btn-icon-only"></i>
                                </a>
                                @endif
                                @if($dataset->type == 'url')
                                <a href="link-dataset/{{$dataset->id}}" target="_blank" class="btn-default mr-1 focus:outline-none focus:shadow-outline">
                                    <i class="fas fa-link btn-icon-only"></i>
                                </a>
                                @endif
                                @can('edit-dataset', $dataset)
                                <a href="/dataset/{{$dataset->id}}" name="edit" class="btn-default mr-1 focus:outline-none focus:shadow-outline">
                                    <i class="fas fa-pen btn-icon-small"></i>Edit
                                </a>
                                <form action="/dataset/{{$dataset->id}}" class="inline-block">
                                    <button type="submit" name="delete" formmethod="POST" class="btn-default btn-red focus:outline-none focus:shadow-outline" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash btn-icon-small"></i>Delete
                                    </button>
                                    {{ csrf_field() }}
                                </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <!-- Pagination -->
            @if($selected_country == '' && $search_text == '')
            <div class="pagination-links-container">
                {{ $datasets->links() }}
            </div>
            @endif
            
        </div>
    </div>
</div>
</x-app-layout>