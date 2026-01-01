@extends('layouts.auth')

@section('content')
    
<section class="h-100 bg-dark">
    <form method="POST" action="{{ route('auth.register') }}" class="h-100">
        @csrf
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col">
        <div class="card card-registration my-4">
          <div class="row g-0">
            <div class="col-xl-6 d-none d-xl-block">
              <img src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-registration/img4.webp"
                alt="Sample photo" class="img-fluid"
                style="border-top-left-radius: .25rem; border-bottom-left-radius: .25rem;" />
            </div>
            <div class="col-xl-6">
              <div class="card-body p-md-5 text-black">
                <h3 class="mb-5 text-uppercase">Sign Up</h3>

                <div class="row">
                  <div class="col-md-6 mb-4">
                    <div data-mdb-input-init class="form-outline">
                      <input type="text" id="name" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror" value="{{ old('name') }}" required autocomplete="name" autofocus />
                      <label class="form-label" for="name">Full Name <span class="text-danger">*</span></label>
                      @error('name')
                          <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                          </span>
                      @enderror
                    </div>
                  </div>
                  <div class="col-md-6 mb-4">
                  </div>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="email" id="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email') }}" required autocomplete="email" />
                  <label class="form-label" for="email">Email Address <span class="text-danger">*</span></label>
                  @error('email')
                      <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                      </span>
                  @enderror
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="password" id="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror" required autocomplete="new-password" />
                  <label class="form-label" for="password">
                    Password <span class="text-danger">*</span>
                  </label>
                  <div class="form-helper">At least 8 characters</div>
                </div>
                
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="password" id="password_confirmation" name="password_confirmation" class="form-control form-control-lg" required autocomplete="new-password" />
                  <label class="form-label" for="password_confirmation">
                    Confirm Password <span class="text-danger">*</span>
                  </label>
                </div>

                <div class="mb-4">
                  <div class="d-flex align-items-center mb-2">
                    <h6 class="mb-0 me-2">Gender</h6>
                    <span class="text-danger">*</span>
                  </div>
                  <div class="d-flex flex-wrap gap-3">
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" 
                             type="radio" 
                             name="gender" 
                             id="femaleGender"
                             value="female" 
                             required 
                             oninvalid="this.setCustomValidity('Please select your gender')"
                             oninput="this.setCustomValidity('')">
                      <label class="form-check-label d-flex align-items-center" for="femaleGender">
                        <i class="fas fa-venus me-2"></i> Female
                      </label>
                    </div>

                    <div class="form-check form-check-inline">
                      <input class="form-check-input" 
                             type="radio" 
                             name="gender" 
                             id="maleGender"
                             value="male" 
                             required>
                      <label class="form-check-label d-flex align-items-center" for="maleGender">
                        <i class="fas fa-mars me-2"></i> Male
                      </label>
                    </div>

                    <div class="form-check form-check-inline">
                      <input class="form-check-input" 
                             type="radio" 
                             name="gender" 
                             id="otherGender"
                             value="other" 
                             required>
                      <label class="form-check-label d-flex align-items-center" for="otherGender">
                        <i class="fas fa-genderless me-2"></i> Other
                      </label>
                    </div>
                  </div>

                </div>

                <div class="mb-4">
                    <div class="d-flex align-items-center mb-2">
                        <h6 class="mb-0 me-2">Marital Status</h6>
                        <span class="text-danger">*</span>
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" 
                                   type="radio" 
                                   name="marital_status" 
                                   id="single"
                                   value="single" 
                                   required
                                   oninvalid="this.setCustomValidity('Please select your marital status')"
                                   oninput="this.setCustomValidity('')">
                            <label class="form-check-label d-flex align-items-center" for="single">
                                <i class="fas fa-user me-2"></i> Single
                            </label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" 
                                   type="radio" 
                                   name="marital_status" 
                                   id="married"
                                   value="married" 
                                   required>
                            <label class="form-check-label d-flex align-items-center" for="married">
                                <i class="fas fa-heart me-2"></i> Married
                            </label>
                        </div>
                    </div>

                    </div>

                <div class="row">
                  <div class="col-md-6 mb-4">
                    <select data-mdb-select-init class="form-select" name="county" required>
                      <option value="" selected disabled>Select County</option>
                      <option value="Baringo">Baringo</option>
                      <option value="Bomet">Bomet</option>
                      <option value="Bungoma">Bungoma</option>
                      <option value="Busia">Busia</option>
                      <option value="Elgeyo-Marakwet">Elgeyo-Marakwet</option>
                      <option value="Embu">Embu</option>
                      <option value="Garissa">Garissa</option>
                      <option value="Homa Bay">Homa Bay</option>
                      <option value="Isiolo">Isiolo</option>
                      <option value="Kajiado">Kajiado</option>
                      <option value="Kakamega">Kakamega</option>
                      <option value="Kericho">Kericho</option>
                      <option value="Kiambu">Kiambu</option>
                      <option value="Kilifi">Kilifi</option>
                      <option value="Kirinyaga">Kirinyaga</option>
                      <option value="Kisii">Kisii</option>
                      <option value="Kisumu">Kisumu</option>
                      <option value="Kitui">Kitui</option>
                      <option value="Kwale">Kwale</option>
                      <option value="Laikipia">Laikipia</option>
                      <option value="Lamu">Lamu</option>
                      <option value="Machakos">Machakos</option>
                      <option value="Makueni">Makueni</option>
                      <option value="Mandera">Mandera</option>
                      <option value="Marsabit">Marsabit</option>
                      <option value="Meru">Meru</option>
                      <option value="Migori">Migori</option>
                      <option value="Mombasa">Mombasa</option>
                      <option value="Murang'a">Murang'a</option>
                      <option value="Nairobi">Nairobi</option>
                      <option value="Nakuru">Nakuru</option>
                      <option value="Nandi">Nandi</option>
                      <option value="Narok">Narok</option>
                      <option value="Nyamira">Nyamira</option>
                      <option value="Nyandarua">Nyandarua</option>
                      <option value="Nyeri">Nyeri</option>
                      <option value="Samburu">Samburu</option>
                      <option value="Siaya">Siaya</option>
                      <option value="Taita-Taveta">Taita-Taveta</option>
                      <option value="Tana River">Tana River</option>
                      <option value="Tharaka-Nithi">Tharaka-Nithi</option>
                      <option value="Trans Nzoia">Trans Nzoia</option>
                      <option value="Turkana">Turkana</option>
                      <option value="Uasin Gishu">Uasin Gishu</option>
                      <option value="Vihiga">Vihiga</option>
                      <option value="Wajir">Wajir</option>
                      <option value="West Pokot">West Pokot</option>
                    </select>
                  </div>
                </div>

                <div class="form-outline mb-4" data-mdb-input-init>
                  <input type="date" 
                         id="date_of_birth" 
                         name="date_of_birth" 
                         class="form-control form-control-lg" 
                         required 
                         max="{{ now()->subYears(18)->format('Y-m-d') }}"
                         onchange="this.setAttribute('data-value', this.value)" />
                  <label class="form-label" for="date_of_birth">Date of Birth</label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="" id="phone_number" class="form-control form-control-lg" />
                  <label class="form-label" for="phone_number">Phone Number</label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="current_location" class="form-control form-control-lg" />
                  <label class="form-label" for="current_location">Current location</label>
                </div>

                <!-- <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example97" class="form-control form-control-lg" />
                  <label class="form-label" for="form3Example97">status</label>
                </div> -->

                <div class="d-flex justify-content-between align-items-center mt-5">
                  <button type="button" onclick="resetForm()" data-mdb-button-init data-mdb-ripple-init class="btn btn-outline-secondary btn-lg">
                    <i class="fas fa-undo me-2"></i>Reset All
                  </button>
                  <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg">
                    Sign Up <i class="fas fa-user-plus ms-2"></i>
                  </button>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
    </form>
    
    <div class="text-center text-white py-3">
        Already have an account? 
        <a href="{{ route('login') }}" class="text-warning fw-bold">Sign In</a>
    </div>
</section>

<script>
function resetForm() {
    // Reset all form inputs
    const form = document.querySelector('form');
    form.reset();
    
    // Reset radio buttons
    document.querySelectorAll('input[type="radio"]').forEach(radio => {
        radio.checked = false;
    });
    
    // Reset date picker
    const dateInput = document.getElementById('date_of_birth');
    if (dateInput) {
        dateInput.value = '';
        dateInput.removeAttribute('data-value');
    }
    
    // Reset select elements
    document.querySelectorAll('select').forEach(select => {
        select.selectedIndex = 0;
    });
    
    // Reset MDB form controls if MDB is being used
    if (typeof mdb !== 'undefined') {
        const formElements = form.querySelectorAll('.form-outline');
        formElements.forEach(element => {
            const input = element.querySelector('input, select, textarea');
            if (input) {
                mdb.Input.getInstance(input)?.update();
            }
        });
    }
}
</script>

@endsection
