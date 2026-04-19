<?php

namespace App\Exports;

use App\Models\Post;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PostsExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize
{
    public function collection()
    {
        return Post::all();
    }

    public function headings(): array
    {
        return ['ID', 'Title', 'Body', 'Category', 'Status', 'Created At'];
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->title,
            $row->body,
            $row->category,
            $row->status,
            $row->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
