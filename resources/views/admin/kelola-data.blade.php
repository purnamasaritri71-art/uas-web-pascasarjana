@extends('layouts.admin')

@section('title', ($meta['title'] ?? 'Kelola Data') . ' — Portal Pengelola')
@section('mobile-title', $meta['title'] ?? 'Kelola Data')

@section('content')
    @php
      $meta = array_merge([
          'title' => 'Kelola Data',
          'desc' => '',
          'button' => 'Tambah Data',
          'resource' => 'admin.news',
          'headers' => ['Judul', 'Ringkasan', 'Tanggal', 'Status', 'Aksi'],
          'formTitle' => 'Form Data',
          'fields' => [],
      ], $meta ?? []);

      $search = $search ?? '';
      $modul = $modul ?? 'berita';
      $item = $item ?? null;

      $formatDate = function ($value, string $format = 'd M Y') {
          if (blank($value)) {
              return '—';
          }
          try {
              return \Illuminate\Support\Carbon::parse($value)->translatedFormat($format);
          } catch (\Throwable) {
              return (string) $value;
          }
      };

      $isSameRow = function ($a, $b) {
          if (! $a || ! $b) {
              return false;
          }
          if (is_object($a) && method_exists($a, 'is')) {
              return $a->is($b);
          }
          return (data_get($a, 'id') !== null) && ((string) data_get($a, 'id') === (string) data_get($b, 'id'));
      };
    @endphp

    <header class="bg-light-surface-container-lowest border-b border-light-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
      <div>
        <h1 class="font-headline text-headline-lg text-light-primary">{{ $meta['title'] }}</h1>
        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $meta['desc'] }}</p>
      </div>
      <button type="button" @click="formOpen = true; $nextTick(() => document.getElementById('crud-form')?.scrollIntoView({ behavior: 'smooth' }))" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary transition-colors duration-state-change cursor-pointer">
        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">add</span>
        <span>{{ $meta['button'] }}</span>
      </button>
    </header>

    <main x-data="{ formOpen: true }" class="flex-1 p-gutter-md lg:p-gutter-xl grid grid-cols-1 xl:grid-cols-12 gap-gutter-xl items-start">
      @if (session('status'))
        <div class="xl:col-span-12 rounded border border-success bg-success-container text-on-success-container px-gutter-md py-3 font-label text-label-md" role="status">
          {{ session('status') }}
        </div>
      @endif

      <section class="xl:col-span-7 flex flex-col gap-gutter-md min-w-0">
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
          <form method="GET" action="{{ route($meta['resource'] . '.index') }}" class="w-full sm:w-72" role="search">
            <label class="flex flex-col gap-gutter-xs">
              <span class="sr-only font-label text-label-md">Cari data</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-headline-sm pointer-events-none" aria-hidden="true">search</span>
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari entri dalam tabel..." class="w-full pl-10 pr-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              </div>
            </label>
          </form>
          <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">Menampilkan {{ $items->count() }} dari {{ method_exists($items, 'total') ? $items->total() : $items->count() }} entri</span>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-x-auto shadow-sm">
          <table class="w-full text-left border-collapse min-w-[640px]">
            <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
              <tr>
                @foreach ($meta['headers'] as $header)
                  <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface {{ $loop->last ? 'text-right' : '' }}">{{ $header }}</th>
                @endforeach
              </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
              @forelse ($items as $row)
                @php $slugOrId = $row->slug ?? $row->id; @endphp
                <tr class="hover:bg-light-surface-container-low transition-colors {{ $isSameRow($item, $row) ? 'bg-light-surface-container-low' : '' }}">
                  @switch($modul)
                    @case('berita')
                      <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface max-w-[260px] break-words">
                        <a href="{{ route('public.berita.show', $slugOrId) }}" target="_blank" class="hover:text-light-secondary hover:underline">{{ $row->title ?? '—' }}</a>
                      </td>
                      <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant max-w-[180px] break-words">{{ \Illuminate\Support\Str::limit($row->excerpt ?? ($row->body ?? ''), 70) }}</td>
                      <td class="px-gutter-md py-3.5 font-mono text-mono-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $formatDate($row->published_at ?? null) }}</td>
                      <td class="px-gutter-md py-3.5">
                        <span class="inline-block whitespace-nowrap px-2 py-0.5 rounded-sm font-label text-label-sm {{ ! empty($row->published_at) ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">{{ ! empty($row->published_at) ? 'Terbit' : 'Draf' }}</span>
                      </td>
                    @break
                    @case('pengumuman')
                      <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface max-w-[260px] break-words">
                        <a href="{{ route('public.pengumuman.show', $slugOrId) }}" target="_blank" class="hover:text-light-secondary hover:underline">{{ $row->title ?? '—' }}</a>
                      </td>
                      <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant max-w-[180px] break-words">{{ \Illuminate\Support\Str::limit($row->body ?? '', 70) }}</td>
                      <td class="px-gutter-md py-3.5 font-mono text-mono-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $formatDate($row->published_at ?? null) }}</td>
                      <td class="px-gutter-md py-3.5">
                        <span class="inline-block whitespace-nowrap px-2 py-0.5 rounded-sm font-label text-label-sm {{ ! empty($row->published_at) ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">{{ ! empty($row->published_at) ? 'Terbit' : 'Draf' }}</span>
                      </td>
                    @break
                    @case('seminar')
                      <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface max-w-[260px] break-words">{{ $row->title ?? '—' }}</td>
                      <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant">{{ $row->speaker ?? '—' }}</td>
                      <td class="px-gutter-md py-3.5"><span class="px-2 py-0.5 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">{{ $row->degree_level ?? '—' }}</span></td>
                      <td class="px-gutter-md py-3.5 font-mono text-mono-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $formatDate($row->event_date ?? null, 'd M Y • H:i') }}<br><span class="font-body text-body-sm">{{ $row->location ?? '' }}</span></td>
                    @break
                    @case('prodi')
                      <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface max-w-[260px] break-words">
                        <a href="{{ route('public.program-studi.show', $slugOrId) }}" target="_blank" class="hover:text-light-secondary hover:underline">{{ $row->name ?? '—' }}</a>
                      </td>
                      <td class="px-gutter-md py-3.5"><span class="px-2 py-0.5 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">{{ $row->degree ?? '—' }}</span></td>
                      <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant">{{ ($row->accreditation ?? '') ?: '—' }}</td>
                      <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant max-w-[180px] break-words">{{ \Illuminate\Support\Str::limit($row->summary ?? '', 70) }}</td>
                    @break
                    @case('fasilitas')
                      <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface max-w-[220px] break-words">
                        <a href="{{ route('public.fasilitas.show', $slugOrId) }}" target="_blank" class="hover:text-light-secondary hover:underline">{{ $row->name ?? '—' }}</a>
                      </td>
                      <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant max-w-[200px] break-words">{{ \Illuminate\Support\Str::limit($row->description ?? '', 70) }}</td>
                      <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant">
                        @if (! empty($row->image_url))
                          <img src="{{ $row->image_url }}" alt="{{ $row->name ?? 'Fasilitas' }}" class="h-10 w-14 rounded object-cover border border-light-outline-variant">
                        @else
                          <span class="text-light-on-surface-variant">Tanpa gambar</span>
                        @endif
                      </td>
                      <td class="px-gutter-md py-3.5 font-mono text-mono-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $formatDate($row->updated_at ?? null) }}</td>
                    @break
                    @case('pengguna')
                      <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface">{{ $row->name ?? '—' }}</td>
                      <td class="px-gutter-md py-3.5"><span class="px-2 py-0.5 rounded-sm {{ (method_exists($row, 'isAdmin') && $row->isAdmin()) ? 'bg-light-primary-container text-light-on-primary-container' : 'bg-light-secondary-container text-light-on-secondary-container' }} font-label text-label-sm">{{ ucfirst((string) ($row->role ?? 'user')) }}</span></td>
                      <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant break-all">{{ $row->email ?? '—' }}</td>
                      <td class="px-gutter-md py-3.5 font-mono text-mono-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $formatDate($row->created_at ?? null) }}</td>
                    @break
                  @endswitch
                  <td class="px-gutter-md py-3.5 text-right">
                    <div class="inline-flex items-center gap-1">
                      <a href="{{ route($meta['resource'] . '.edit', $slugOrId) }}" aria-label="Ubah data" class="p-1.5 rounded text-light-primary hover:bg-light-surface-container">
                        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">edit</span>
                      </a>
                      @php $isCurrentUser = ($modul === 'pengguna') && auth()->check() && ((string) auth()->id() === (string) ($row->id ?? '')); @endphp
                      @unless ($isCurrentUser)
                        <form method="POST" action="{{ route($meta['resource'] . '.destroy', $slugOrId) }}" onsubmit="return confirm('Hapus entri ini?')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" aria-label="Hapus data" class="p-1.5 rounded text-light-error hover:bg-light-error-container cursor-pointer">
                            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">delete</span>
                          </button>
                        </form>
                      @endunless
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="{{ count($meta['headers']) }}" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">Belum ada data yang cocok.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if (method_exists($items, 'links'))
          {{ $items->links() }}
        @endif
      </section>

      <section id="crud-form" :class="formOpen ? 'flex' : 'hidden lg:flex'" class="xl:col-span-5 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex-col gap-gutter-md">
        <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
          <h2 class="font-headline text-headline-md text-light-primary">{{ $meta['formTitle'] }}</h2>
          <span class="px-2.5 py-0.5 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">{{ $item ? 'Mode Sunting' : 'Mode Baru' }}</span>
        </div>

        @if ($errors->any())
          <div class="rounded border border-light-error bg-light-error-container text-light-on-error-container p-gutter-md font-body text-body-sm" role="alert">
            <ul class="list-disc pl-5 flex flex-col gap-1">
              @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ $item ? route($meta['resource'] . '.update', $item->id) : route($meta['resource'] . '.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
          @csrf
          @if ($item)
            @method('PUT')
          @endif

          @foreach ($meta['fields'] as $name => $field)
            @php
              $type = $field['type'] ?? 'text';
              $value = in_array($type, ['password'], true) ? null : old($name, data_get($item, $name));
              if ($type === 'datetime-local' && filled($value) && ! $errors->has($name)) {
                  try {
                      $value = \Illuminate\Support\Carbon::parse($value)->format('Y-m-d\TH:i');
                  } catch (\Throwable) {
                  }
              }
            @endphp
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-on-surface">{{ $field['label'] ?? $name }} @if (! empty($field['required']) || (! empty($field['requiredOnCreate']) && ! $item)) <span class="text-light-error">*</span> @endif</span>
              @if ($type === 'textarea')
                <textarea name="{{ $name }}" rows="{{ $field['rows'] ?? 3 }}" @if (! empty($field['required'])) required @endif class="w-full px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">{{ $value }}</textarea>
              @elseif ($type === 'select')
                <select name="{{ $name }}" @if (! empty($field['required'])) required @endif class="w-full px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                  @foreach (($field['options'] ?? []) as $optionValue => $optionLabel)
                    <option value="{{ $optionValue }}" @selected($value === $optionValue)>{{ $optionLabel }}</option>
                  @endforeach
                </select>
              @elseif ($type === 'file')
                @if ($item && isset($meta['image']) && $meta['image'] === $name)
                  @php $currentUrl = data_get($item, $name . '_url'); @endphp
                  @if ($currentUrl)
                    <img src="{{ $currentUrl }}" alt="Pratinjau {{ $field['label'] ?? $name }}" class="h-24 w-full rounded object-cover border border-light-outline-variant">
                    <span class="font-mono text-body-sm text-light-on-surface-variant break-all">{{ data_get($item, $name) }}</span>
                  @endif
                @endif
                <input type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" class="w-full px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              @else
                <input type="{{ $type }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : $value }}" @if (! empty($field['required']) || (! empty($field['requiredOnCreate']) && ! $item)) required @endif @if ($type === 'password') autocomplete="new-password" @endif class="w-full px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              @endif
              @error($name)
                <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
              @enderror
              @if (! empty($field['help']))
                <span class="font-body text-body-sm text-light-on-surface-variant">{{ $field['help'] }}</span>
              @endif
            </label>
          @endforeach

          <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-wrap items-center justify-end gap-gutter-sm">
            @if ($item)
              <a href="{{ route($meta['resource'] . '.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">Batal</a>
            @endif
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary cursor-pointer">
              <span>{{ $item ? 'Simpan Perubahan' : 'Simpan Data' }}</span>
            </button>
          </div>
        </form>
      </section>
    </main>
@endsection
