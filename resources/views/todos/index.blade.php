<x-layouts.base-layout>
    <x-slot:title>
        Todos
    </x-slot:title>
    <x-slot:styles>
        <style>
            h1 {
                color: blue;
            }
        </style>
    </x-slot:styles>
    <x-slot:scripts>
        <script>
            console.log('Todos page loaded');
        </script>
    </x-slot:scripts>
    <h1>Todos</h1>
</x-layouts.base-layout>