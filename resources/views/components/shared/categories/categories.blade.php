<!-- Categories -->
<div class="electro-page-grid__item">
    <div class="electro-categories-card">
        <div class="electro-categories-card__body">
            <h5 class="electro-categories-card__title">Categories</h5>
            <div class="electro-categories-table-wrapper">
                <table class="electro-categories-table">
                    <thead class="electro-categories-table__head">
                        <tr>
                            <th class="electro-categories-table__th electro-categories-table__th--number">N°</th>
                            <th class="electro-categories-table__th">Name</th>
                            <th class="electro-categories-table__th electro-categories-table__th--description">Descripción</th>
                            <th class="electro-categories-table__th">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="electro-categories-table__body">
                        @php
                            $countCategories = 0;
                        @endphp
                        @foreach ($categories as $category)
                            <tr class="electro-categories-table__row">
                                <td data-label="N°" class="electro-categories-table__td electro-categories-table__td--number">{{ $countCategories++ }}</td>
                                <td data-label="Name" class="electro-categories-table__td">{{ $category->name }}</td>
                                <td data-label="Descripción" class="electro-categories-table__td electro-categories-table__td--description">{{ $category->description }}</td>
                                <td data-label="Actions" class="electro-categories-table__td electro-categories-table__td--actions">
                                    <a href="#" class="electro-categories-btn electro-categories-btn--show">Ver</a>
                                    @if (auth()->user()->role === 'sys_admin' || auth()->user()->role === 'admin')
                                        <a href="#" class="electro-categories-btn electro-categories-btn--edit">Edit</a>
                                        <form action="#" method="POST" class="electro-categories-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="electro-categories-btn electro-categories-btn--delete">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
