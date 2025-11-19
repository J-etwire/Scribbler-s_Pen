<x-layout title="Paraphraser">
  <div class="max-w-4xl mx-auto mb-10 text-gray-200">
    <h1 class="text-3xl font-bold text-center mb-8 text-blue-400"><i class="fa-solid fa-file-pen"></i> Paraphraser</h1>
          <!-- Unified Container -->
        <div class="bg-gray-900 border border-gray-700 rounded-xl shadow-lg p-6">
          <!-- INPUT -->
          <form id="paraphraseForm">
            <div class="mb-6">
              <h2 class="text-lg font-semibold mb-3 text-gray-300">Your Text</h2>
              @csrf
              <textarea id="inputText" rows="7" class="w-full p-4 rounded-lg bg-gray-800 text-gray-100 border border-gray-700 focus:ring-2 focus:ring-blue-500 outline-none resize-none" placeholder="Enter text to paraphrase..."></textarea>
            </div>
          </form>
          <div class="mt-4">
            <button id="paraphraseBtn" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 transition text-white rounded-lg font-semibold">
              Paraphrase
            </button>
          </div>
          <!-- Divider Line -->
          <div class="border-t border-gray-700 my-6"></div>
          <!-- OUTPUT -->
          <div>
            <h2 class="text-lg font-semibold mb-3 text-gray-300">Result</h2>
            <textarea id="outputText" rows="7" class="w-full p-4 rounded-lg bg-gray-800 text-gray-100 border border-gray-700 resize-none" placeholder="Your paraphrased text will appear here..." readonly></textarea>
          </div>
          <!-- Buttons -->
          
        </div>
    </div>

<script>
document.getElementById('paraphraseBtn').addEventListener('click', async function() {
  const inputText = document.getElementById('inputText').value.trim();
  const outputBox = document.getElementById('outputText');

  if (!inputText) {
    outputBox.value = "⚠️ Please enter some text first.";
    return;
  }

  outputBox.value = "⏳ Paraphrasing... please wait.";

  const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  try {
  const response = await fetch("/paraphrase", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": token
    },
    body: JSON.stringify({ text: inputText })
  });

  const data = await response.json();
  outputBox.value = data.paraphrased ?? "❌ No paraphrased text returned.";
  }
  catch (error) {
    console.error(error);
    outputBox.value = "⚠️ Error connecting to API";
  }
});
</script>

</x-layout>
