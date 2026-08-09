<div class="table-responsive">
    <table {{ $attributes->merge(['class' => 'table']) }}>
        @if(isset($headers))
            <thead>
                <tr>
                    {{ $headers }}
                </tr>
            </thead>
        @endif
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>
