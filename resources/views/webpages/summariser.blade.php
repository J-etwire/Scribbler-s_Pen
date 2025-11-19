<x-layout title="Summariser">
  <div class="max-w-6xl mx-auto mb-10 text-gray-200">
    <h1 class="text-3xl font-bold text-center mb-8 text-blue-400"><i class="fa-solid fa-book"></i> Summariser</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Input Form Section-->
      <form id="summariseForm">
        <div class="bg-gray-900 border border-gray-700 rounded-xl p-6 shadow-lg flex flex-col">
        <h2 class="text-lg font-semibold mb-3 text-gray-300">Your Text</h2>
        @csrf
        <textarea id="inputText" rows="14" class="flex-1 p-4 rounded-lg bg-gray-800 text-gray-100 border border-gray-700 focus:ring-2 focus:ring-blue-500 outline-none resize-none" placeholder="Enter text to summarise..."></textarea>
        <button type="button" id="summariseBtn" class="mt-4 py-3 bg-blue-600 hover:bg-blue-700 transition text-white rounded-lg font-semibold">
            Summarise
        </button>
        </div>
      </form>
      <!-- Result Section-->
      <div class="bg-gray-900 border border-gray-700 rounded-xl p-6 shadow-lg flex flex-col">
        <h2 class="text-lg font-semibold mb-3 text-gray-300">Result</h2>
        <textarea id="outputText" rows="14" class="flex-1 p-4 rounded-lg bg-gray-800 text-gray-100 border border-gray-700 resize-none" placeholder="Your summary will appear here..." readonly></textarea>
      </div>
    </div>
  </div>

<script>
document.getElementById('summariseBtn').addEventListener('click', async function() {
  const inputText = document.getElementById('inputText').value.trim();
  const outputBox = document.getElementById('outputText');

  if (!inputText) {
    outputBox.value = "⚠️ Please enter some text first.";
    return;
  }

  outputBox.value = "⏳ Summarising... please wait.";

  const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  try {
    const response = await fetch("/summarise", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": token
      },
      body: JSON.stringify({ text: inputText })
    });

    const data = await response.json();
    outputBox.value = data.summary ?? "❌ No summary returned.";
  } catch (error) {
    console.error(error);
    outputBox.value = "⚠️ Error connecting to API";
  }
});
</script>

</x-layout>
