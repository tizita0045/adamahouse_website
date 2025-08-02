function reply() {
    const input = document.getElementById("userInput").value.toLowerCase();
    let response = "Sorry, I didn't understand.";
  
    if (input.includes("rent")) response = "You can browse houses from the top menu.";
    else if (input.includes("hello")) response = "Hello! How can I help?";
    else if (input.includes("price")) response = "Prices depend on the house listing.";
    else if (input.includes("payment")) response = "Landlords pay 5% when removing listings.";
  
    const chatbox = document.getElementById("chatbox");
    chatbox.innerHTML += `<p><strong>You:</strong> ${input}</p><p><strong>Bot:</strong> ${response}</p>`;
    chatbox.scrollTop = chatbox.scrollHeight;
  }
  