 {{-- Code --}}
 <h6>1. {{ tr('umkm_information') }}</h6>
 <div class="mb-3">
     <label for="code" class="form-label is-required">{{ tr('code') }}</label>
     <input type="text" id="code" name="code" class="form-control @error('code') is-invalid @enderror"
         value="{{ old('code', $umkm->code ?? 'UMKM-' . date('ymdhis')) }}" required>
     @error('code')
         <div class="invalid-feedback">{{ $message }}</div>
     @enderror
 </div>

 {{-- Name --}}
 <div class="mb-3">
     <label for="name" class="form-label is-required">{{ tr('name') }}</label>
     <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
         placeholder="e.g Kedai Seblak Kang Cemil" value="{{ old('name', $umkm->name ?? '') }}" required>
     @error('name')
         <div class="invalid-feedback">{{ $message }}</div>
     @enderror
 </div>

 {{-- Image --}}
 <div class="mb-3">
     <label for="image" class="form-label {{ isset($umkm) ? '' : 'is-required' }}">{{ tr('image') }}</label>
     <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror"
         accept="image/*" {{ isset($umkm) ? '' : 'required' }}>
     @if (isset($umkm) && $umkm->image)
         <div class="mt-2">
             <img src="{{ asset('storage/' . $umkm->image) }}" alt="image" class="img-thumbnail"
                 style="max-height: 120px;">
         </div>
     @endif
     @error('image')
         <div class="invalid-feedback">{{ $message }}</div>
     @enderror
 </div>

 {{-- Description --}}
 <div class="mb-3">
     <label for="description" class="form-label">{{ tr('description') }}</label>
     <textarea id="description" name="description" rows="3"
         class="form-control @error('description') is-invalid @enderror"
         placeholder="e.g Kedai Seblak Kang Cemil adalah warung jual seblak.">{{ old('description', $umkm->description ?? '') }}</textarea>
     @error('description')
         <div class="invalid-feedback">{{ $message }}</div>
     @enderror
 </div>

 {{-- Status --}}
 <div class="mb-3">
     <label for="status" class="form-label is-required">{{ tr('status') }}</label>
     <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
         <option value="Active" {{ old('status', $umkm->status ?? 'Active') == 'Active' ? 'selected' : '' }}>
             {{ tr('active') }}
         </option>
         <option value="Inactive" {{ old('status', $umkm->status ?? 'Active') == 'Inactive' ? 'selected' : '' }}>
             {{ tr('inactive') }}
         </option>
     </select>
     @error('status')
         <div class="invalid-feedback">{{ $message }}</div>
     @enderror
 </div>
 {{-- <hr class="my-6 mx-n6">
 <h6>2. {{ tr('umkm_owner_account') }}</h6> --}}
