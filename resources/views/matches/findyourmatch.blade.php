@extends('layouts.frontend')

@section('content')


    <div class="container row gy-5">
        <div class="container row gy-5">
            <!-- Welcome message - show for new users -->
            <div class="welcome-message" id="welcomeMessage">
                <h2><i class="bi bi-stars"></i> Welcome! Let's get to know you</h2>
                <p>Select the characteristics that best describe you</p>
            </div>
            <div class="section-title">
                <i class="bi bi-person-hearts"></i>
                <span>Your Personality Traits</span>
            </div>

            <div class="selection-counter">
                Selected: <strong id="selectedCount">0</strong> / 10 traits
            </div>

            <form id="matchForm" method="POST" action="{{ route('matches.store') }}">
                @csrf
                <div class="characters-grid">
                    <!-- Character trait items -->
                    <div class="character-item" onclick="toggleCharacter(this)">
                        <input type="checkbox" name="characters[]" value="adventurous" id="char1">
                        <label for="char1" class="character-label">
                            <div class="character-icon">
                                <i class="bi bi-airplane"></i>
                            </div>
                            <div class="character-info">
                                <h3>Adventurous</h3>
                                <p>Love to explore new places</p>
                            </div>
                        </label>
                        <div class="checkmark"><i class="bi bi-check-lg"></i></div>
                    </div>

                    <div class="character-item" onclick="toggleCharacter(this)">
                        <input type="checkbox" name="characters[]" value="creative" id="char2">
                        <label for="char2" class="character-label">
                            <div class="character-icon">
                                <i class="bi bi-palette"></i>
                            </div>
                            <div class="character-info">
                                <h3>Creative</h3>
                                <p>Artistic and imaginative</p>
                            </div>
                        </label>
                        <div class="checkmark"><i class="bi bi-check-lg"></i></div>
                    </div>

                    <div class="character-item" onclick="toggleCharacter(this)">
                        <input type="checkbox" name="characters[]" value="outgoing" id="char3">
                        <label for="char3" class="character-label">
                            <div class="character-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="character-info">
                                <h3>Outgoing</h3>
                                <p>Social butterfly</p>
                            </div>
                        </label>
                        <div class="checkmark"><i class="bi bi-check-lg"></i></div>
                    </div>

                    <div class="character-item" onclick="toggleCharacter(this)">
                        <input type="checkbox" name="characters[]" value="intellectual" id="char4">
                        <label for="char4" class="character-label">
                            <div class="character-icon">
                                <i class="bi bi-book"></i>
                            </div>
                            <div class="character-info">
                                <h3>Intellectual</h3>
                                <p>Deep thinker and curious</p>
                            </div>
                        </label>
                        <div class="checkmark"><i class="bi bi-check-lg"></i></div>
                    </div>

                    <div class="character-item" onclick="toggleCharacter(this)">
                        <input type="checkbox" name="characters[]" value="romantic" id="char5">
                        <label for="char5" class="character-label">
                            <div class="character-icon">
                                <i class="bi bi-heart"></i>
                            </div>
                            <div class="character-info">
                                <h3>Romantic</h3>
                                <p>Love gestures and surprises</p>
                            </div>
                        </label>
                        <div class="checkmark"><i class="bi bi-check-lg"></i></div>
                    </div>

                    <div class="character-item" onclick="toggleCharacter(this)">
                        <input type="checkbox" name="characters[]" value="athletic" id="char6">
                        <label for="char6" class="character-label">
                            <div class="character-icon">
                                <i class="bi bi-trophy"></i>
                            </div>
                            <div class="character-info">
                                <h3>Athletic</h3>
                                <p>Active and health-conscious</p>
                            </div>
                        </label>
                        <div class="checkmark"><i class="bi bi-check-lg"></i></div>
                    </div>

                    <div class="character-item" onclick="toggleCharacter(this)">
                        <input type="checkbox" name="characters[]" value="humorous" id="char7">
                        <label for="char7" class="character-label">
                            <div class="character-icon">
                                <i class="bi bi-emoji-laughing"></i>
                            </div>
                            <div class="character-info">
                                <h3>Humorous</h3>
                                <p>Love to laugh and joke</p>
                            </div>
                        </label>
                        <div class="checkmark"><i class="bi bi-check-lg"></i></div>
                    </div>

                    <div class="character-item" onclick="toggleCharacter(this)">
                        <input type="checkbox" name="characters[]" value="ambitious" id="char8">
                        <label for="char8" class="character-label">
                            <div class="character-icon">
                                <i class="bi bi-rocket"></i>
                            </div>
                            <div class="character-info">
                                <h3>Ambitious</h3>
                                <p>Goal-oriented and driven</p>
                            </div>
                        </label>
                        <div class="checkmark"><i class="bi bi-check-lg"></i></div>
                    </div>

                    <div class="character-item" onclick="toggleCharacter(this)">
                        <input type="checkbox" name="characters[]" value="caring" id="char9">
                        <label for="char9" class="character-label">
                            <div class="character-icon">
                                <i class="bi bi-heart-pulse"></i>
                            </div>
                            <div class="character-info">
                                <h3>Caring</h3>
                                <p>Empathetic and kind</p>
                            </div>
                        </label>
                        <div class="checkmark"><i class="bi bi-check-lg"></i></div>
                    </div>

                    <div class="character-item" onclick="toggleCharacter(this)">
                        <input type="checkbox" name="characters[]" value="spontaneous" id="char10">
                        <label for="char10" class="character-label">
                            <div class="character-icon">
                                <i class="bi bi-lightning"></i>
                            </div>
                            <div class="character-info">
                                <h3>Spontaneous</h3>
                                <p>Love surprises and excitement</p>
                            </div>
                        </label>
                        <div class="checkmark"><i class="bi bi-check-lg"></i></div>
                    </div>
                </div>

                <button type="submit" class="btn-find-match" id="findMatchBtn" disabled>
                    <i class="bi bi-search-heart"></i>
                    Find My Perfect Match
                </button>
            </form>
        </div>
    </div>

    <script>
        // Check if user is new or returning (you'll implement this in Laravel)
        const isNewUser = true; // This should come from your backend

        if (!isNewUser) {
            document.getElementById('welcomeMessage').style.display = 'none';
        }

        function toggleCharacter(element) {
            const checkbox = element.querySelector('input[type="checkbox"]');
            checkbox.checked = !checkbox.checked;

            if (checkbox.checked) {
                element.classList.add('selected');
            } else {
                element.classList.remove('selected');
            }

            updateCounter();
        }

        function updateCounter() {
            const checkboxes = document.querySelectorAll('input[name="characters[]"]:checked');
            const count = checkboxes.length;
            document.getElementById('selectedCount').textContent = count;

            const btn = document.getElementById('findMatchBtn');
            btn.disabled = count === 0;
        }

        document.getElementById('matchForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const selectedCharacters = Array.from(document.querySelectorAll('input[name="characters[]"]:checked'))
                .map(cb => cb.value);

            console.log('Selected characters:', selectedCharacters);

            // Here you would send data to Laravel backend
            // For now, redirect to matches page
            window.location.href = 'my-matches.html';
        });
    </script>

@endsection
