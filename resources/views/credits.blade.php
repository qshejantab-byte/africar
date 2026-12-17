<x-layout title="Photo credits | AFRICAR" description="Sources and licences of the photos on this website." :styles="['inner']">
    <section class="credits">
        <h1>Photo credits</h1>
        <p>Photos marked "from the AFRICAR fleet" belong to AFRICAR. All other photos are temporary and come from Wikimedia Commons. Edited versions of ShareAlike photos are available under the same licence as the original.</p>
        <ul>
            @foreach (collect(config('photos'))->where('temporary', true) as $photo)
                <li><a href="{{ $photo['source'] }}">{{ $photo['title'] }}</a> by {{ $photo['author'] }},
                    @if ($photo['licence_url'])<a href="{{ $photo['licence_url'] }}">{{ $photo['licence'] }}</a>@else{{ $photo['licence'] }}@endif. {{ $photo['changes'] }}.</li>
            @endforeach
        </ul>
        <h2>The hills</h2>
        <p>The line under the menu and the hills at the end of each page are the real heights of Rwanda from Lake Kivu to Akagera, drawn steeper than they are. They come from the <a href="https://dataspace.copernicus.eu/explore-data/data-collections/copernicus-contributing-missions/collections-description/COP-DEM">Copernicus DEM</a> through <a href="https://open-meteo.com/en/docs/elevation-api">Open-Meteo</a> (<a href="https://creativecommons.org/licenses/by/4.0/">CC BY 4.0</a>). © DLR e.V. 2010-2014 and © Airbus Defence and Space GmbH 2014-2018, provided under Copernicus by the European Union and ESA, all rights reserved.</p>
    </section>
</x-layout>
