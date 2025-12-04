(async function () {
    // Load ethers.js dynamically 
    const script = document.createElement("script");
    script.src = "https://cdn.jsdelivr.net/npm/ethers@5.7.2/dist/ethers.umd.min.js";
    document.head.appendChild(script);

    script.onload = function () {
        const btn = document.getElementById("connectWalletBtn");

        btn.addEventListener("click", async () => {
            if (typeof window.ethereum === "undefined") {
                alert("MetaMask not detected. Please install MetaMask.");
                return;
            }

            const provider = new ethers.providers.Web3Provider(window.ethereum);

            // Request wallet connectionawait provider.send("eth_requestAccounts", []);
            
            const signer = provider.getSigner();
            const address = await signer.getAddress();

            document.getElementById("walletAddress").innerText = "Wallet: " + address;

            // Example ERC-20 Token Contract (USDT on Ethereum mainnet)const tokenAddress = "0xdAC17F958D2ee523a2206206994597C13D831ec7";
            const tokenABI = [
                "function balanceOf(address) view returns (uint)",
                "function decimals() view returns (uint8)"            ];

            const contract = new ethers.Contract(tokenAddress, tokenABI, provider);
            
            // Fetch token balanceconst balance = await contract.balanceOf(address);
            const decimals = await contract.decimals();

            const finalBalance = Number(balance) / 10 ** decimals;

            document.getElementById("tokenBalance").innerText =
                "🪙 USDT Balance: " + finalBalance;
        });
    };
})();