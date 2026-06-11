<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Car;
use App\Models\CarVariant;
use App\Models\Lead;

#[Layout('components.layouts.app')]
class KalkulatorKredit extends Component
{
    public $cars;
    public $variants = [];
    
    public $name = '';
    public $phone_number = '';
    public $address = '';
    public $selectedCarId = '';
    public $selectedVariantId = '';
    public $dpPercentage = 20;
    public $tenor = 36;
    public $request_home_visit = false;

    // Derived properties
    public $otrPrice = 0;
    public $dpAmount = 0;
    public $monthlyInstallment = 0;
    public $interestRate = 0.08; // 8% flat

    public function mount()
    {
        $this->cars = Car::where('is_active', true)->get();
    }

    public function updatedSelectedCarId($value)
    {
        $this->variants = CarVariant::where('car_id', $value)->get();
        $this->selectedVariantId = '';
        $this->resetCalculations();
    }

    public function updatedSelectedVariantId($value)
    {
        if ($value) {
            $variant = CarVariant::find($value);
            $this->otrPrice = $variant->price;
            $this->calculate();
        } else {
            $this->resetCalculations();
        }
    }

    public function updatedDpPercentage()
    {
        $this->calculate();
    }

    public function updatedTenor()
    {
        $this->calculate();
    }

    public function calculate()
    {
        if (!$this->otrPrice) return;

        $this->dpAmount = ($this->dpPercentage / 100) * $this->otrPrice;
        $principal = $this->otrPrice - $this->dpAmount;
        
        $years = $this->tenor / 12;
        $totalInterest = $principal * $this->interestRate * $years;
        $totalLoan = $principal + $totalInterest;
        
        $this->monthlyInstallment = $this->tenor > 0 ? ($totalLoan / $this->tenor) : 0;
    }

    public function resetCalculations()
    {
        $this->otrPrice = 0;
        $this->dpAmount = 0;
        $this->monthlyInstallment = 0;
    }

    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string',
            'selectedVariantId' => 'required|exists:car_variants,id',
            'dpPercentage' => 'required|numeric|min:10|max:100',
            'tenor' => 'required|numeric|min:12',
        ]);

        Lead::create([
            'name' => $this->name,
            'phone_number' => $this->phone_number,
            'address' => $this->address,
            'car_variant_id' => $this->selectedVariantId,
            'tenor' => $this->tenor,
            'dp_amount' => $this->dpAmount,
            'request_home_visit' => $this->request_home_visit,
        ]);

        $variant = CarVariant::with('car')->find($this->selectedVariantId);
        $carName = $variant->car->name . ' ' . $variant->name;
        
        $message = "Halo Daihatsu Wonosobo,\n\n";
        $message .= "Saya berminat dengan mobil *{$carName}*.\n";
        $message .= "Nama: {$this->name}\n";
        $message .= "Alamat: {$this->address}\n";
        $message .= "Rencana DP: {$this->dpPercentage}% (Rp " . number_format($this->dpAmount, 0, ',', '.') . ")\n";
        $message .= "Tenor: {$this->tenor} Bulan\n";
        $message .= "Estimasi Angsuran: Rp " . number_format($this->monthlyInstallment, 0, ',', '.') . " / bulan\n\n";
        $message .= $this->request_home_visit ? "Mohon jadwalkan Sales untuk berkunjung ke rumah saya." : "Mohon info lebih lanjut.";

        $waNumber = '6285227888956';
        $waUrl = "https://wa.me/{$waNumber}?text=" . urlencode($message);

        return redirect()->away($waUrl);
    }

    public function render()
    {
        return view('livewire.kalkulator-kredit');
    }
}
