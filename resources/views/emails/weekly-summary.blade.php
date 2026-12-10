<x-mail::message>
# Your weekly money recap, {{ $name }}

Here is what happened in MoneyMate during **{{ $periodLabel }}**.

<x-mail::panel>
**Income:** {{ $symbol }}{{ number_format($income, 2) }}  
**Expenses:** {{ $symbol }}{{ number_format($expense, 2) }}  
**Net:** {{ $symbol }}{{ number_format($net, 2) }}  
**Transactions recorded:** {{ $transactionCount }}
</x-mail::panel>

@if ($net >= 0)
Nice work — you ended the week ahead. Keep the momentum going by assigning a job to any leftover cash.
@else
Spending outpaced income this week. Review your largest expenses and consider adjusting one budget category before next week.
@endif

<x-mail::button :url="$dashboardUrl">
Open MoneyMate
</x-mail::button>

Thanks for using MoneyMate.<br>
The MoneyMate team
</x-mail::message>
