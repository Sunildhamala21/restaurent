<?php
  
  namespace App\Exports;

  use App\Models\EmailSubscriber;
  use App\Models\Subscriber;
  use Maatwebsite\Excel\Concerns\FromCollection;
  use Maatwebsite\Excel\Concerns\WithHeadings;

  class SubscriberExport implements FromCollection, WithHeadings
  {
    //   public function collection()
    //   {
    //     return EmailSubscriber::select('name', 'email','created_at')->get();

    //   }

      public function collection()
    {
        return EmailSubscriber::select('name', 'email')->get();
    }

    public function headings(): array
    {
        return ["Name", "Email"];
    }

  }
  