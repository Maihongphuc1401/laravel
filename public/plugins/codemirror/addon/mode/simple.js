ersion>
						</appv:Versions>
					</appv:TypeLibrary>
				</appv:TypeLibraries>
			</appv:COM>
		</appv:Extension>
		<appv:Extension Category="AppV.COM">
			<appv:COM>
				<appv:x86>
					<appv:Interfaces>
						<appv:Interface>
							<appv:InterfaceId>{8A64A872-FC6B-4D4A-926E-3A3689562C1C}</appv:InterfaceId>
							<appv:Description>CustomTaskPaneEvents</appv:Description>
							<appv:ProxyStubClassId>{00020424-0000-0000-C000-000000000046}</appv:ProxyStubClassId>
							<appv:TypeLibrary>
								<appv:TypeLibraryId>{2DF8D04C-5BFA-101B-BDE5-00AA0044DE52}</appv:TypeLibraryId>
								<appv:VersionNumber>2.8</appv:VersionNumber>
							</appv:TypeLibrary>
						</appv:Interface>
					</appv:Interfaces>
				</appv:x86>
				<appv:TypeLibraries>
					<appv:TypeLibrary>
						<appv:TypeLibraryId>{2DF8D04C-5BFA-101B-BDE5-00AA0044DE52}</appv:TypeLibraryId>
						<appv:Versions>
							<appv:Version>
								<appv:VersionNumber>2.8</appv:VersionNumber>
								<appv:Name>Microsoft Office 16.0 Object Library</appv:Name>
								<appv:Flags>0</appv:Flags>
								<appv:Libraries>
									<appv:Library>
										<appv:Index>0</appv:Index>
										<appv:Win32>[{ProgramFilesCommonX86}]\Microsoft Shared\OFFICE16\MSO.DLL</appv:Win32>
									</appv:Library>
								</appv:Libraries>
							</appv:Version>
						</appv:Versions>
					</appv:TypeLibrary>
				</appv:TypeLibraries>
			</appv:COM>
		</appv:Extension>
		<appv:Extension Category="AppV.COM">
			<appv:COM>
				<appv:x86>
					<appv:Interfaces>
						<appv:Interface>
							<appv:InterfaceId>{919AA22C-B9AD-11D3-8D59-0050048384E3}</appv:InterfaceId>
							<appv:Description>ILicValidator</appv:Description>
							<appv:ProxyStubClassId>{00020424-0000-0000-C000-000000000046}</appv:ProxyStubClassId>
							<appv:TypeLibrary>
								<appv:TypeLibraryId>{2DF8D04C-5BFA-101B-BDE5-00AA0044DE52}</appv:TypeLibraryId>
								<appv:VersionNumber>2.8</appv:VersionNumber>
							</appv:TypeLibrary>
						</appv:Interface>
					</appv:Interfaces>
				</appv:x86>
				<appv:TypeLibraries>
					<appv:TypeLibrary>
						<appv:TypeLibraryId>{2DF8D04C-5BFA-101B-BDE5-00AA0044DE52}</appv:TypeLibraryId>
						<appv:Versions>
							<appv:Version>
								<appv:VersionNumber>2.8</appv:VersionNumber>
								<appv:Name>Microsoft Office 16.0 Object Library</appv:Name>
								<appv:Flags>0</appv:Flags>
								<appv:Libraries>
									<appv:Library>
										<appv:Index>0</appv:Index>
										<appv:Win32>[{ProgramFilesCommonX86}]\Microsoft Shared\OFFICE16\MSO.DLL</appv:Win32>
									</appv:Library>
								</appv:Libraries>
							</appv:Version>
						</appv:Versions>
					</appv:TypeLibrary>
				</appv:TypeLibraries>
			</appv:COM>
		</appv:Extension>
		<appv:Extension Category="AppV.COM">
			<appv:COM>
				<appv:x86>
					<appv:Interfaces>
						<appv:Interface>
							<appv:InterfaceId>{A98639A1-CB0C-4A5C-A511-96547F752ACD}</appv:InterfaceId>
							<appv:Description>IMsoHyperlinks</appv:Description>
							<appv:ProxyStubClassId>{00020424-0000-0000-C000-000000000046}</appv:ProxyStubClassId>
							<appv:TypeLibrary>
								<appv:TypeLibraryId>{2DF8D04C-5BFA-101B-BDE5-00AA0044DE52}</appv:TypeLibraryId>
								<appv:VersionNumber>2.8</appv:VersionNumber>
							</appv:TypeLibrary>
						</appv:Interface>
					</appv:Interfaces>
				</appv:x86>
				<appv:TypeLibraries>
					<appv:TypeLibrary>
						<appv:TypeLibraryId>{2DF8D04C-5BFA-101B-BDE5-00AA0044DE52}</appv:TypeLibraryId>
						<appv:Versions>
							<appv:Version>
								<appv:VersionNumber>2.8</appv:VersionNumber>
								<appv:Name>Microsoft Office 16.0 Object Library</appv:Name>
								<appv:Flags>0</appv:Flags>
								<appv:Libraries>
									<appv:Library>
										<appv:Index>0</appv:Index>
										<appv:Win32>[{ProgramFilesCommonX86}]\Microsoft Shared\OFFICE16\MSO.DLL</appv:Win32>
									</appv:Library>
								</appv:Libraries>
							</appv:Version>
						</appv:Versions>
					</appv:TypeLibrary>
				</appstream.current())))
            stream.pos = stream.start + m.index;
          return tok;
        }
      }

      var curState = states[state.state];
      for (var i = 0; i < curState.length; i++) {
        var rule = curState[i];
        var matches = (!rule.data.sol || stream.sol()) && stream.match(rule.regex);
        if (matches) {
          if (rule.data.next) {
            state.state = rule.data.next;
          } else if (rule.data.push) {
            (state.stack || (state.stack = [])).push(state.state);
            state.state = rule.data.push;
          } else if (rule.data.pop && state.stack && state.stack.length) {
            state.state = state.stack.pop();
          }

          if (rule.data.mode)
            enterLocalMode(config, state, rule.data.mode, rule.token);
          if (rule.data.indent)
            state.indent.push(stream.indentation() + config.indentUnit);
          if (rule.data.dedent)
            state.indent.pop();
          var token = rule.token
          if (token && token.apply) token = token(matches)
          if (matches.length > 2 && rule.token && typeof rule.token != "string") {
            for (var j = 2; j < matches.length; j++)
              if (matches[j])
                (state.pending || (state.pending = [])).push({text: matches[j], token: rule.token[j - 1]});
            stream.backUp(matches[0].length - (matches[1] ? matches[1].length : 0));
            return token[0];
          } else if (token && token.join) {
            return token[0];
          } else {
            return token;
          }
        }
      }
      stream.next();
      return null;
    };
  }

  function cmp(a, b) {
    if (a === b) return true;
    if (!a || typeof a != "object" || !b || typeof b != "object") return false;
    var props = 0;
    for (var prop in a) if (a.hasOwnProperty(prop)) {
      if (!b.hasOwnProperty(prop) || !cmp(a[prop], b[prop])) return false;
      props++;
    }
    for (var prop in b) if (b.hasOwnProperty(prop)) props--;
    return props == 0;
  }

  function enterLocalMode(config, state, spec, token) {
    var pers;
    if (spec.persistent) for (var p = state.persistentStates; p && !pers; p = p.next)
      if (spec.spec ? cmp(spec.spec, p.spec) : spec.mode == p.mode) pers = p;
    var mode = pers ? pers.mode : spec.mode || CodeMirror.getMode(config, spec.spec);
    var lState = pers ? pers.state : CodeMirror.startState(mode);
    if (spec.persistent && !pers)
      state.persistentStates = {mode: mode, spec: spec.spec, state: lState, next: state.persistentStates};

    state.localState = lState;
    state.local = {mode: mode,
                   end: spec.end && toRegex(spec.end),
                   endScan: spec.end && spec.forceEnd !== false && toRegex(spec.end, false),
                   endToken: token && token.join ? token[token.length - 1] : token};
  }

  function indexOf(val, arr) {
    for (var i = 0; i < arr.length; i++) if (arr[i] === val) return true;
  }

  function indentFunction(states, meta) {
    return function(state, textAfter, line) {
      if (state.local && state.local.mode.indent)
        return state.local.mode.indent(state.localState, textAfter, line);
      if (state.indent == null || state.local || meta.dontIndentStates && indexOf(state.state, meta.dontIndentStates) > -1)
        return CodeMirror.Pass;

      var pos = state.indent.length - 1, rules = states[state.state];
      scan: for (;;) {
        for (var i = 0; i < rules.length; i++) {
          var rule = rules[i];
          if (rule.data.dedent && rule.data.dedentIfLineStart !== false) {
            var m = rule.regex.exec(textAfter);
            if (m && m[0]) {
              pos--;
              if (rule.next || rule.push) rules = states[rule.next || rule.push];
              textAfter = textAfter.slice(m[0].length);
              continue scan;
            }
          }
        }
        break;
      }
      return pos < 0 ? 0 : state.indent[pos];
    };
  }
});
