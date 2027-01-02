<?php

namespace App\Livewire;

use App\Models\Property;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Catalogue extends Component
{
    use WithPagination;

    public string $search = '';

    public string $startDate = '';

    public string $endDate = '';

    /** @return array<string, list<string>> */
    protected function rules(): array
    {
        return [
            'startDate' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'endDate' => ['required', 'date_format:Y-m-d', 'after:startDate'],
        ];
    }

    /** @return array<string, string> */
    protected function messages(): array
    {
        return [
            'startDate.*' => 'La date d\'arrivée doit être une date valide à partir d\'aujourd\'hui.',
            'endDate.*' => 'La date de départ doit être postérieure à la date d\'arrivée.',
        ];
    }

    // Appelée par Livewire à chaque changement de filtre
    public function updated(): void
    {
        $this->resetPage();
        $this->resetValidation();

        if ($this->startDate !== '' && $this->endDate !== '') {
            $this->validate();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'startDate', 'endDate']);
        $this->resetPage();
        $this->resetValidation();
    }

    public function render(): View
    {
        $properties = Property::query()
            ->when($this->search !== '', function (Builder $query) {
                $query->where(function (Builder $query) {
                    $query->where('name', 'like', "%{$this->search}%")
                        ->orWhere('description', 'like', "%{$this->search}%");
                });
            })
            ->when($this->hasValidPeriod(), function (Builder $query) {
                $query->available(Carbon::parse($this->startDate), Carbon::parse($this->endDate));
            })
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(9);

        return view('livewire.catalogue', ['properties' => $properties]);
    }

    public function hasValidPeriod(): bool
    {
        return Validator::make($this->only(['startDate', 'endDate']), $this->rules())->passes();
    }
}
